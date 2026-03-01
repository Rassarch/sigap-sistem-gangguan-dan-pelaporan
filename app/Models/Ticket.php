<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Ticket extends Model
{
    protected $fillable = [
        'no_tiket',
        'tracking_hash',
        'tracking_code',
        'id_pelanggan',
        'nama_pelanggan',
        'jenis_gangguan',
        'id_odp',
        'status',
        'is_massal',
        'teknisi_id',
        'estimated_arrival',
        'lat_odp',
        'lng_odp',
    ];

    protected $casts = [
        'is_massal' => 'boolean',
        'estimated_arrival' => 'datetime',
    ];

    /* =====================
     | CLASSIFICATION LOGIC
     ===================== */

    public function isHomeVisit(): bool
    {
        return in_array($this->jenis_gangguan, [
            'Loss (Merah)',
            'Modem Rusak',
            'Upgrade ONT',
        ]);
    }

    public function isNetworkIssue(): bool
    {
        return in_array($this->jenis_gangguan, [
            'Massive Outage',
            'Intermittent',
            'Kabel Putus (Pusat)',
        ]);
    }

    /* =====================
     | RELATION
     ===================== */

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    /* =====================
     | ETA & DISTANCE HELPER
     ===================== */

    /**
     * Estimasi waktu kedatangan teknisi ke ODP
     */
    public function estimatedArrivalText(): string
    {
        if (
            !$this->teknisi ||
            !$this->teknisi->lat_now ||
            !$this->teknisi->lng_now ||
            !$this->lat_odp ||
            !$this->lng_odp
        ) {
            return 'Menghitung...';
        }

        // Hitung jarak (km)
        $distance = $this->calculateDistance(
            $this->lat_odp,
            $this->lng_odp,
            $this->teknisi->lat_now,
            $this->teknisi->lng_now
        );

        // Asumsi kecepatan rata-rata motor teknisi 30 km/jam
        $timeInMinutes = ($distance / 30) * 60;

        return round($timeInMinutes) . ' Menit (' . round($distance, 1) . ' km)';
    }

    /**
     * Rumus Haversine
     */
    private function calculateDistance(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2
    ): float {
        $earthRadius = 6371; // KM

        $latFrom = deg2rad($lat1);
        $latTo   = deg2rad($lat2);
        $lonFrom = deg2rad($lng1);
        $lonTo   = deg2rad($lng2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) *
            pow(sin($lonDelta / 2), 2)
        ));

        return $earthRadius * $angle;
    }

    /* =====================
     | AUTO GENERATION
     ===================== */

    protected static function booted()
    {
        static::creating(function ($ticket) {
            $ticket->tracking_hash = Str::upper(Str::random(10));

            if (!$ticket->tracking_code) {
                $ticket->tracking_code = strtoupper(Str::random(10));
            }

            if (!$ticket->no_tiket) {
                $ticket->no_tiket = 'TT-' . now()->format('Ymd') . '-' . rand(1000, 9999);
            }
        });
    }
}
