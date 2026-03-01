<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Tampilkan halaman tracking berdasarkan kode unik (hash atau code).
     */
    public function show(string $identifier)
    {
        $ticket = $this->findTicket($identifier);

        return view('tracking.show', compact('ticket'));
    }

    /**
     * API untuk status live tracking teknisi.
     */
    public function liveStatus(string $identifier)
    {
        $ticket = $this->findTicket($identifier);

        return response()->json([
            'ticket_no'   => $ticket->no_tiket,
            'status'      => $ticket->status,
            'eta'         => $ticket->estimatedArrivalText(),
            'technician'  => $ticket->teknisi?->name ?? 'Belum ditugaskan',
            'tech_lat'    => $ticket->teknisi->lat_now ?? null,
            'tech_lng'    => $ticket->teknisi->lng_now ?? null,
            'progress'    => $ticket->is_massal ? rand(60, 90) : null,
            'last_update' => $ticket->updated_at->diffForHumans(),
        ]);
    }

    /**
     * Helper untuk mencari tiket berdasarkan hash atau code.
     */
    private function findTicket(string $identifier): Ticket
    {
        return Ticket::query()
            ->where('tracking_hash', $identifier)
            ->orWhere('tracking_code', $identifier)
            ->with('teknisi')
            ->firstOrFail();
    }
}