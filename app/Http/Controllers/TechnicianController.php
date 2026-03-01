<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TechnicianController extends Controller
{
    /* ==========================
     | 1. DASHBOARD TEKNISI
     ========================== */
    public function dashboard()
    {
        $technician = Auth::user();

        $myTickets = Ticket::where('teknisi_id', $technician->id)
            ->whereIn('status', ['Open', 'Assigned', 'In Progress', 'Dispatched', 'OTW'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total' => Ticket::where('teknisi_id', $technician->id)->count(),
            'active' => Ticket::where('teknisi_id', $technician->id)
                ->whereIn('status', ['Open', 'Assigned', 'In Progress', 'Dispatched', 'OTW'])
                ->count(),
            'completed' => Ticket::where('teknisi_id', $technician->id)
                ->where('status', 'Resolved')
                ->count(),
        ];

        return view('technicians.dashboard', compact('myTickets', 'stats'));
    }

    /* ==========================
     | 2. HISTORY TIKET
     ========================== */
    public function history()
    {
        $technician = Auth::user();

        $tickets = Ticket::where('teknisi_id', $technician->id)
            ->where('status', 'Resolved')
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

        return view('technicians.history', compact('tickets'));
    }

    /* ==========================
     | 3. PROFIL TEKNISI
     ========================== */
    public function profile()
    {
        $technician = Auth::user();
        return view('technicians.profile', compact('technician'));
    }

    /* ==========================
     | 4. UPDATE STATUS KETERSEDIAAN TEKNISI
     ========================== */
    public function updateAvailability(Request $request)
    {
        $request->validate([
            'status' => 'required|in:available,busy,offline'
        ]);

        $technician = Auth::user();
        $technician->status_ketersediaan = $request->status;
        $technician->save();

        return redirect()->back()->with('success', 'Status ketersediaan berhasil diperbarui');
    }

    /* ==========================
     | 5. UPDATE STATUS TIKET
     ========================== */
    public function updateTicketStatus(Request $request, Ticket $ticket)
    {
        $statusMap = [
            'Dispatched'  => 'OTW',
            'OTW'         => 'In Progress',
            'In Progress' => 'Resolved',
        ];

        if (!isset($statusMap[$ticket->status])) {
            return back()->with('error', 'Status tidak valid untuk diperbarui.');
        }

        $newStatus = $statusMap[$ticket->status];
        $ticket->status = $newStatus;
        $ticket->save();

        if ($newStatus === 'Resolved') {
            $user = Auth::user();
            $user->status_ketersediaan = 'available';
            $user->save();
        }

        return back()->with('success', "Status tiket diperbarui ke: $newStatus");
    }

    /* ==========================
     | 6. UPDATE LOKASI TEKNISI
     ========================== */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $user = Auth::user();
        $user->lat_now = $request->lat;
        $user->lng_now = $request->lng;
        $user->save();

        return response()->json(['success' => true]);
    }

    /* ==========================
     | 7. CRUD TEKNISI (ADMIN)
     ========================== */
    public function index(Request $request)
    {
        $query = User::where('role', 'technician');

        if ($request->filled('spesialisasi')) {
            $query->where('spesialisasi', $request->spesialisasi);
        }

        if ($request->filled('mitra')) {
            $query->where('mitra', $request->mitra);
        }

        $technicians = $query->get();

        return view('admin.technicians.index', compact('technicians'));
    }

    public function create()
    {
        return view('admin.technicians.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'wilayah'  => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'plat_nomor' => $request->plat_nomor,
            'wilayah' => $request->wilayah,
            'mitra' => $request->mitra,
            'spesialisasi' => $request->spesialisasi,
            'status_ketersediaan' => 'available', // default
            'role' => 'technician',
        ]);

        return redirect()->route('technicians.index')
            ->with('success', 'Teknisi baru berhasil ditambahkan!');
    }

    public function show(User $technician)
    {
        return view('admin.technicians.show', compact('technician'));
    }

    public function edit(User $technician)
    {
        return view('admin.technicians.edit', compact('technician'));
    }

    public function update(Request $request, User $technician)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $technician->id,
            'wilayah' => 'nullable|string|max:255',
        ]);

        $technician->update([
            'name' => $request->name,
            'email' => $request->email,
            'plat_nomor' => $request->plat_nomor,
            'wilayah' => $request->wilayah,
            'mitra' => $request->mitra,
            'spesialisasi' => $request->spesialisasi,
            'role' => 'technician',
        ]);

        return redirect()->route('technicians.index')
            ->with('success', 'Data teknisi berhasil diperbarui!');
    }

    public function destroy(User $technician)
    {
        $technician->delete();

        return redirect()->route('technicians.index')
            ->with('success', 'Teknisi berhasil dihapus!');
    }
}