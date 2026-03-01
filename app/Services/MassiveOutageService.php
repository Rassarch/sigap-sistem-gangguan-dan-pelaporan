<?php
namespace App\Services;

use App\Models\Ticket;

class MassiveOutageService
{
    public static function detect(Ticket $ticket): void
    {
        if (!$ticket->id_odp) return;

        $count = Ticket::where('id_odp', $ticket->id_odp)
            ->where('created_at', '>=', now()->subMinutes(60))
            ->count();

        if ($count >= 5) {
            Ticket::where('id_odp', $ticket->id_odp)
                ->update(['is_massal' => true]);
        }
    }
}
