<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $lastWeek = Carbon::today()->subWeek();

        // 1. TIKET AKTIF HARI INI
        $ticketsActive = Ticket::whereDate('created_at', $today)
            ->where('status', '!=', 'Resolved')
            ->latest()
            ->with('teknisi')
            ->get();

        // 2. TIKET SELESAI HARI INI
        $ticketsResolved = Ticket::where('status', 'Resolved')
            ->whereDate('updated_at', $today)
            ->latest()
            ->with('teknisi')
            ->get();

        // 3. PERHITUNGAN STATISTIK + PERCENTAGE CHANGE
        // Total Tiket Hari Ini
        $totalToday = Ticket::whereDate('created_at', $today)
            ->where('status', '!=', 'Resolved')
            ->count();
        $totalYesterday = Ticket::whereDate('created_at', $yesterday)
            ->where('status', '!=', 'Resolved')
            ->count();
        $totalChange = $this->calculatePercentageChange($totalToday, $totalYesterday);

        // Massive Outage Hari Ini
        $massiveToday = Ticket::where('is_massal', true)
            ->whereDate('created_at', $today)
            ->count();
        $massiveYesterday = Ticket::where('is_massal', true)
            ->whereDate('created_at', $yesterday)
            ->count();
        $massiveChange = $this->calculatePercentageChange($massiveToday, $massiveYesterday);

        // Tiket Selesai Hari Ini
        $resolvedToday = Ticket::where('status', 'Resolved')
            ->whereDate('updated_at', $today)
            ->count();
        $resolvedYesterday = Ticket::where('status', 'Resolved')
            ->whereDate('updated_at', $yesterday)
            ->count();
        $resolvedChange = $this->calculatePercentageChange($resolvedToday, $resolvedYesterday);

        // 4. STATS DENGAN PERCENTAGE CHANGE
        $stats = [
            'total' => [
                'count' => $totalToday,
                'change' => $totalChange,
                'trend' => $totalChange >= 0 ? 'up' : 'down'
            ],
            'massive' => [
                'count' => $massiveToday,
                'change' => $massiveChange,
                'trend' => $massiveChange >= 0 ? 'up' : 'down'
            ],
            'resolved' => [
                'count' => $resolvedToday,
                'change' => $resolvedChange,
                'trend' => $resolvedChange >= 0 ? 'up' : 'down'
            ],
            'weekly_trend' => $this->getWeeklyTrend(),
        ];

        $massiveExists = Ticket::where('is_massal', true)->exists();
        $technicians = User::where('role', 'technician')->get();

        // === Tambahan untuk filter dropdown di dashboard ===
        $jenis_gangguan = Ticket::select('jenis_gangguan')->distinct()->pluck('jenis_gangguan');
        $wilayahList = Ticket::select('wilayah')->distinct()->pluck('wilayah');
        $statusList = Ticket::select('status')->distinct()->pluck('status');

        // Jika request AJAX untuk live update, return JSON
        if ($request->ajax()) {
            return response()->json([
                'stats' => $stats,
                'ticketsActive' => $ticketsActive,
                'ticketsResolved' => $ticketsResolved->count(),
            ]);
        }

        return view('dashboard', [
            'massiveExists' => $massiveExists,
            'ticketsActive' => $ticketsActive,
            'ticketsResolved' => $ticketsResolved,
            'stats' => $stats,
            'technicians' => $technicians,
            'jenis_gangguan' => $jenis_gangguan,
            'wilayahList' => $wilayahList,
            'statusList' => $statusList,
        ]);
    }

    /**
     * Hitung persentase perubahan
     */
    private function calculatePercentageChange($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        
        return round((($current - $previous) / $previous) * 100, 1);
    }

    /**
     * Ambil data trend mingguan (untuk chart nanti)
     */
    private function getWeeklyTrend(): array
    {
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $trend[$date->format('D')] = Ticket::whereDate('created_at', $date)->count();
        }
        return $trend;
    }

    /**
     * Endpoint khusus untuk live update stats
     */
    public function liveStats()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $stats = [
            'total' => Ticket::whereDate('created_at', $today)
                ->where('status', '!=', 'Resolved')
                ->count(),
            'massive' => Ticket::where('is_massal', true)
                ->whereDate('created_at', $today)
                ->count(),
            'resolved' => Ticket::where('status', 'Resolved')
                ->whereDate('updated_at', $today)
                ->count(),
        ];

        return response()->json($stats);
    }
}