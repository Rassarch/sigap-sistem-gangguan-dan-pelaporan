<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Services\MassiveOutageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    /* ==========================
     | 1. TELEGRAM SMART PARSER
     | (AJAX Request dari Dashboard)
     ========================== */
    public function parseTelegram(Request $request)
    {
        $request->validate(['raw_text' => 'required|string']);
        $text = $request->input('raw_text');

        preg_match('/ID(?: Pelanggan)?\s*:\s*(\S+)/i', $text, $pelanggan);
        preg_match('/NAMA(?: Pelanggan)?\s*:\s*([^\/]+)/i', $text, $nama);
        preg_match('/ODP\s*:\s*(\S+)/i', $text, $odp);
        preg_match('/(?:Gangguan|KENDALA)\s*:\s*(.+)/i', $text, $gangguan);

        return response()->json([
            'success' => true,
            'data' => [
                'id_pelanggan'   => $pelanggan[1] ?? null,
                'nama_pelanggan' => trim($nama[1] ?? null),
                'id_odp'         => $odp[1] ?? null,
                'jenis_gangguan' => trim($gangguan[1] ?? null),
            ]
        ]);
    }

    /* ==========================
     | 2. CREATE TICKET FORM
     | Ambil teknisi yang available
     ========================== */
    public function create()
    {
        $technicians = User::where('role', 'technician')
            ->where('status_ketersediaan', 'available')
            ->get();

        $odpMarkers = [
            'ODP-METRO-01' => ['lat' => -5.1158, 'lng' => 105.3069],
            'ODP-GAYA-01'  => ['lat' => -5.0123, 'lng' => 105.1234],
        ];

        return view('admin.tickets.create', compact('technicians', 'odpMarkers'));
    }

    public function edit(Ticket $ticket)
    {
        $technicians = User::where('role', 'technician')->get();
        return view('admin.tickets.edit', compact('ticket', 'technicians'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'id_pelanggan'   => 'required',
            'nama_pelanggan' => 'required',
            'id_odp'         => 'required',
            'jenis_gangguan' => 'required',
            'status'         => 'required'
        ]);

        $oldStatus = $ticket->status;
        $ticket->update($data);

        if ($ticket->status === 'Resolved' && $oldStatus !== 'Resolved') {
            if ($ticket->teknisi_id) {
                User::where('id', $ticket->teknisi_id)->update([
                    'status_ketersediaan' => 'available'
                ]);
            }
        }

        return redirect()->route('tickets.index')
            ->with('success', 'Data tiket #' . $ticket->no_tiket . ' berhasil diperbarui!');
    }

    public function destroy(Ticket $ticket)
    {
        if ($ticket->teknisi_id) {
            User::where('id', $ticket->teknisi_id)->update(['status_ketersediaan' => 'available']);
        }

        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dihapus');
    }

    /* ==========================
     | 3. STORE TICKET (FLOW BARU)
     ========================== */
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan'   => 'required|string',
            'nama_pelanggan' => 'nullable|string',
            'jenis_gangguan' => 'required|string',
            'id_odp'         => 'nullable|string',
            'teknisi_id'     => 'nullable|exists:users,id',
        ]);

        $availableTechs = User::where('spesialisasi', $request->spesialisasi)
            ->where('status_ketersediaan', 'available')
            ->take(2)
            ->get();

        if ($availableTechs->count() < 2) {
            return back()->withErrors('Minimal 2 teknisi harus tersedia untuk divisi ini.');
        }

        $ticket = Ticket::create([
            'id_pelanggan'   => $request->id_pelanggan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_gangguan' => $request->jenis_gangguan,
            'id_odp'         => $request->id_odp,
            'spesialisasi'   => $request->spesialisasi,
            'status'         => 'Dispatched',
        ]);

        $ticket->teknisi()->sync($availableTechs->pluck('id'));

        foreach ($availableTechs as $tech) {
            $tech->update(['status_ketersediaan' => 'busy']);
        }

        MassiveOutageService::detect($ticket);

        return redirect()->route('dashboard')->with('new_ticket', $ticket->id);
    }

    /* ==========================
     | 4. PUBLIC TRACKING
     ========================== */
    public function track(string $code)
    {
        $ticket = Ticket::with('teknisi')->where('tracking_code', $code)->firstOrFail();
        return view('tracking.show', compact('ticket'));
    }

    public function index(Request $request)
    {
        $tickets = Ticket::query()
            ->when($request->filled('jenis_gangguan'), fn($q) => $q->where('jenis_gangguan', $request->jenis_gangguan))
            ->when($request->filled('wilayah'), fn($q) => $q->where('wilayah', $request->wilayah))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->paginate(10);

        $jenis_gangguan = Ticket::select('jenis_gangguan')->distinct()->pluck('jenis_gangguan');
        $wilayahList = Ticket::select('wilayah')->distinct()->pluck('wilayah');
        $statusList = Ticket::select('status')->distinct()->pluck('status');

        return view('admin.tickets.index', compact('tickets','jenis_gangguan','wilayahList','statusList'));
    }

    public function technicians()
    {
        $technicians = User::where('role', 'technician')->get();
        return view('admin.technicians.index', compact('technicians'));
    }

    public function resolve(Ticket $ticket)
    {
        $ticket->update(['status' => 'Resolved']);

        if ($ticket->teknisi_id) {
            User::where('id', $ticket->teknisi_id)->update([
                'status_ketersediaan' => 'available'
            ]);
        }

        return back()->with('success', 'Gangguan selesai! Teknisi kini berstatus Ready.');
    }

    public function assign(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'teknisi_id' => 'required|exists:users,id',
        ]);

        $ticket = Ticket::find($request->ticket_id);
        $ticket->update([
            'teknisi_id' => $request->teknisi_id,
            'status' => 'In Progress',
        ]);

        $technician = User::find($request->teknisi_id);
        $technician->update([
            'status_ketersediaan' => 'busy'
        ]);

        return redirect()->route('dashboard')->with('success', "Teknisi {$technician->name} berhasil dikerahkan!");
    }

    /* ==========================
     | 5. UPDATE STATUS (BY TEKNISI)
     ========================== */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:Open,Assigned,In Progress,Resolved'
        ]);

        if ($ticket->teknisi_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $ticket->status = $request->status;
        $ticket->save();

        // Optional: kirim notifikasi ke pelanggan
        // $this->notifyCustomer($ticket);

        return redirect()->back()->with('success', 'Status tiket berhasil diperbarui');
    }
}