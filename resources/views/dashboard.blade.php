@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Admin Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Monitoring gangguan realtime Telkom Metro</p>
        </div>
        <div class="flex items-center gap-2">
            <select class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                <option>Today</option>
                <option>Last 7 Days</option>
                <option>Last 30 Days</option>
            </select>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- CARD 1: Total Tiket -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-blue-50 to-transparent rounded-full -translate-y-12 translate-x-12 opacity-50"></div>
            
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-ticket-alt text-blue-600 text-xl"></i>
                    </div>
                    @if($stats['total']['change'] != 0)
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $stats['total']['trend'] == 'up' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                            {{ $stats['total']['trend'] == 'up' ? '+' : '-' }}{{ abs($stats['total']['change']) }}%
                        </span>
                    @endif
                </div>
                
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Tiket</p>
                <div class="flex items-end gap-2">
                    <p class="text-4xl font-black text-gray-800">{{ $stats['total']['count'] ?? 0 }}</p>
                    <p class="text-sm text-gray-400 mb-1.5">tiket hari ini</p>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Trend 7 hari: 
                        <span class="font-bold {{ end($stats['weekly_trend']) > reset($stats['weekly_trend']) ? 'text-green-600' : 'text-red-600' }}">
                            {{ end($stats['weekly_trend']) > reset($stats['weekly_trend']) ? '↑ Naik' : '↓ Turun' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- CARD 2: Massive Outage -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-red-50 to-transparent rounded-full -translate-y-12 translate-x-12 opacity-50"></div>
            
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    @if($stats['massive']['change'] != 0)
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $stats['massive']['trend'] == 'up' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                            {{ $stats['massive']['trend'] == 'up' ? '+' : '-' }}{{ abs($stats['massive']['change']) }}%
                        </span>
                    @endif
                </div>
                
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Massive Outage</p>
                <div class="flex items-end gap-2">
                    <p class="text-4xl font-black text-red-600">{{ $stats['massive']['count'] ?? 0 }}</p>
                    <p class="text-sm text-gray-400 mb-1.5">gangguan massal</p>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Status: 
                        <span class="font-bold {{ $stats['massive']['count'] > 0 ? 'text-red-600 animate-pulse' : 'text-green-600' }}">
                            {{ $stats['massive']['count'] > 0 ? '⚠ WARNING' : '✓ Normal' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- CARD 3: Tiket Selesai -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-green-50 to-transparent rounded-full -translate-y-12 translate-x-12 opacity-50"></div>
            
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    @if($stats['resolved']['change'] != 0)
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $stats['resolved']['trend'] == 'up' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $stats['resolved']['trend'] == 'up' ? '+' : '-' }}{{ abs($stats['resolved']['change']) }}%
                        </span>
                    @endif
                </div>
                
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Tiket Selesai</p>
                <div class="flex items-end gap-2">
                    <p class="text-4xl font-black text-green-600">{{ $stats['resolved']['count'] ?? 0 }}</p>
                    <p class="text-sm text-gray-400 mb-1.5">resolved</p>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Completion rate: 
                        <span class="font-bold text-green-600">
                            {{ $stats['total']['count'] > 0 ? round(($stats['resolved']['count'] / $stats['total']['count']) * 100, 1) : 0 }}%
                        </span>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- CHARTS ROW -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Tren Gangguan (Line Chart) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Tren Gangguan</h3>
                    <p class="text-xs text-gray-500 mt-1">7 Hari Terakhir</p>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <span class="text-xs text-gray-600 font-medium">Tiket Masuk</span>
                    </div>
                </div>
            </div>
            <div id="weeklyTrendChart"></div>
        </div>

        <!-- KPI Efisiensi (Radial Bar) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Efisiensi Penyelesaian</h3>
                    <p class="text-xs text-gray-500 mt-1">Target KPI Harian</p>
                </div>
            </div>
            <div id="kpiRadialChart"></div>
        </div>

    </div>

    <!-- ADDITIONAL CHARTS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Distribusi Status Tiket (Donut) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="mb-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Status Tiket</h3>
                <p class="text-xs text-gray-500 mt-1">Distribusi real-time</p>
            </div>
            <div id="ticketStatusChart"></div>
        </div>

        <!-- Ketersediaan Teknisi -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="mb-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Ketersediaan Teknisi</h3>
                <p class="text-xs text-gray-500 mt-1">Status personil lapangan</p>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Available</p>
                            <p class="text-xs text-gray-500">Siap ditugaskan</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="text-right">
                            <p class="text-2xl font-black text-gray-800">{{ $technicians->where('status_ketersediaan', 'available')->count() }}</p>
                        </div>
                        <span class="px-2 py-1 bg-green-100 text-green-600 rounded-lg text-xs font-bold">
                            +5%
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-circle-notch fa-spin text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Busy</p>
                            <p class="text-xs text-gray-500">Sedang bertugas</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="text-right">
                            <p class="text-2xl font-black text-gray-800">{{ $technicians->where('status_ketersediaan', 'busy')->count() }}</p>
                        </div>
                        <span class="px-2 py-1 bg-orange-100 text-orange-600 rounded-lg text-xs font-bold">
                            -2%
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-times text-red-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Offline</p>
                            <p class="text-xs text-gray-500">Tidak aktif</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-black text-gray-800">{{ $technicians->where('status_ketersediaan', 'offline')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- LIVE MONITORING TABLE -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                <h2 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Live Ticket Monitoring</h2>
            </div>
            <div class="mb-6">
                <!-- Filter Button -->
                <div class="flex items-center gap-2">
                    <button 
                        type="button"
                        id="filterToggleBtn"
                        class="px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-xl text-xs font-medium transition-colors"
                    >
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                </div>

                <!-- Filter Form (Hidden by default) -->
                <div id="filterForm" style="display: none;" class="mt-4 bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                    <form method="GET" action="{{ route('tickets.index') }}">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <!-- Jenis Gangguan -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-2">
                                    Jenis Gangguan
                                </label>
                                <select 
                                    name="jenis_gangguan"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                >
                                    <option value="">-- Semua Gangguan --</option>
                                    @foreach($jenis_gangguan as $jg)
                                        <option value="{{ $jg }}" {{ request('jenis_gangguan') == $jg ? 'selected' : '' }}>
                                            {{ $jg }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Wilayah -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-2">
                                    Wilayah
                                </label>
                                <select 
                                    name="wilayah"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                >
                                    <option value="">-- Semua Wilayah --</option>
                                    @foreach($wilayahList as $w)
                                        <option value="{{ $w }}" {{ request('wilayah') == $w ? 'selected' : '' }}>
                                            {{ $w }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-2">
                                    Status
                                </label>
                                <select 
                                    name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                >
                                    <option value="">-- Semua Status --</option>
                                    @foreach($statusList as $s)
                                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                                            {{ ucfirst($s) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2">
                            <button 
                                type="submit"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors"
                            >
                                <i class="fas fa-search mr-1"></i> Terapkan Filter
                            </button>
                            <a 
                                href="{{ route('tickets.index') }}"
                                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors"
                            >
                                <i class="fas fa-times mr-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No Tiket</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">ODP</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($ticketsActive as $ticket)
                    <tr class="{{ $ticket->is_massal ? 'bg-red-50/30' : 'hover:bg-gray-50' }} transition-colors">

                        <!-- NO TIKET -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @if(!$ticket->teknisi_id)
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                    </span>
                                @endif
                                <span class="font-bold text-sm text-gray-800">{{ $ticket->no_tiket }}</span>
                            </div>
                        </td>

                        <!-- PELANGGAN -->
                        <td class="px-6 py-4">
                            <p class="font-semibold text-sm text-gray-800">{{ $ticket->nama_pelanggan }}</p>
                            <p class="text-xs text-gray-500">{{ $ticket->id_pelanggan }}</p>
                        </td>

                        <!-- ODP -->
                        <td class="px-6 py-4 text-center">
                            <span class="font-black text-sm text-gray-800">{{ $ticket->id_odp }}</span>
                        </td>

                        <!-- JENIS -->
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-bold uppercase">
                                {{ $ticket->jenis_gangguan }}
                            </span>
                        </td>

                        <!-- STATUS -->
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusConfig = [
                                    'Open' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'label' => 'WAITING'],
                                    'Assigned' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'ASSIGNED'],
                                    'Resolved' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'label' => 'RESOLVED'],
                                ];
                                $config = $statusConfig[$ticket->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'label' => $ticket->status];
                            @endphp
                            
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase {{ $config['bg'] }} {{ $config['text'] }} {{ $ticket->status == 'Open' ? 'animate-pulse' : '' }}">
                                {{ $config['label'] }}
                            </span>
                        </td>

                        <!-- AKSI -->
                        <td class="px-6 py-4 text-center">
                            @if(!$ticket->teknisi_id)
                                <button
                                    @click="$dispatch('open-dispatch-modal', { ticketId: {{ $ticket->id }} })"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-2">
                                    <i class="fas fa-user-plus"></i>
                                    <span>Assign</span>
                                </button>
                            @else
                                <div class="flex items-center justify-center gap-2">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <span class="text-green-600 text-xs font-bold">Assigned</span>
                                </div>
                            @endif
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                                </div>
                                <p class="text-gray-500 font-medium">Belum ada tiket aktif hari ini</p>
                                <p class="text-gray-400 text-sm mt-1">Sistem siap menerima laporan gangguan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- DISPATCH MODAL -->
    <div x-data="{ 
            show: false, 
            ticketId: null, 
            activeFilter: 'Semua',
            technicians: {{ $technicians->where('status_ketersediaan', 'available')->toJson() }}
        }" 
        @open-dispatch-modal.window="show = true; ticketId = $event.detail.ticketId"
        x-show="show" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;">
        
        <div x-show="show" 
             x-transition.opacity 
             @click="show = false"
             class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <div x-show="show" 
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            @click.away="show = false"
            class="relative bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden">
            
            <!-- Modal Header -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-black text-gray-800">Kerahkan Teknisi</h3>
                        <p class="text-xs text-gray-500 mt-1">Pilih personil yang tersedia di lapangan</p>
                    </div>
                    <button @click="show = false" class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide">
                    <template x-for="type in ['Semua', 'PSB', 'Assurance', 'Maintenance']" :key="type">
                        <button 
                            @click="activeFilter = type"
                            :class="activeFilter === type ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap"
                            x-text="type">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Technician List -->
            <div class="p-6 space-y-3 max-h-96 overflow-y-auto custom-scrollbar">
                <template x-for="tech in technicians" :key="tech.id">
                    <div x-show="activeFilter === 'Semua' || tech.spesialisasi === activeFilter"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0">
                        
                        <form action="{{ route('tickets.assign') }}" method="POST">
                            @csrf
                            <input type="hidden" name="ticket_id" :value="ticketId">
                            <input type="hidden" name="teknisi_id" :value="tech.id">
                            
                            <button type="submit" class="w-full flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-red-50 hover:border-red-200 border-2 border-transparent transition-all group text-left">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center font-bold text-white shadow-lg shadow-red-200 uppercase text-sm" x-text="tech.name.substring(0,2)">
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm" x-text="tech.name"></p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-map-marker-alt text-red-500"></i>
                                            <span x-text="tech.wilayah"></span> • <span x-text="tech.spesialisasi || 'Generalist'"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm group-hover:bg-red-600 group-hover:text-white transition-all">
                                    <i class="fas fa-arrow-right text-sm"></i>
                                </div>
                            </button>
                        </form>
                    </div>
                </template>
            </div>

            <!-- Modal Footer -->
            <div class="p-6 border-t border-gray-100">
                <button @click="show = false" class="w-full py-3 text-gray-500 text-xs font-bold uppercase tracking-wider hover:text-gray-700 transition-colors">
                    Batalkan
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    const filterBtn = document.getElementById('filterToggleBtn');
    const filterForm = document.getElementById('filterForm');
    
    if (filterBtn && filterForm) {
        filterBtn.addEventListener('click', function() {
            if (filterForm.style.display === 'none') {
                filterForm.style.display = 'block';
            } else {
                filterForm.style.display = 'none';
            }
        });
    }
    
    // Weekly Trend Line Chart
    const weeklyTrendOptions = {
        series: [{
            name: 'Tiket Masuk',
            data: @json(array_values($stats['weekly_trend']))
        }],
        chart: {
            type: 'area',
            height: 280,
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        colors: ['#DC2626'],
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.1,
                stops: [0, 90, 100]
            }
        },
        xaxis: {
            categories: @json(array_keys($stats['weekly_trend'])),
            labels: {
                style: {
                    colors: '#6B7280',
                    fontSize: '12px',
                    fontWeight: 600
                }
            },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                style: {
                    colors: '#6B7280',
                    fontSize: '12px',
                    fontWeight: 600
                }
            }
        },
        grid: {
            borderColor: '#F3F4F6',
            strokeDashArray: 4
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function(val) {
                    return val + " tiket"
                }
            }
        }
    };
    const weeklyChart = new ApexCharts(document.querySelector("#weeklyTrendChart"), weeklyTrendOptions);
    weeklyChart.render();

    // KPI Radial Chart
    const completionRate = {{ $stats['total']['count'] > 0 ? round(($stats['resolved']['count'] / $stats['total']['count']) * 100) : 0 }};
    const kpiOptions = {
        series: [completionRate],
        chart: {
            type: 'radialBar',
            height: 280
        },
        plotOptions: {
            radialBar: {
                hollow: {
                    size: '65%'
                },
                dataLabels: {
                    name: {
                        fontSize: '14px',
                        color: '#6B7280',
                        offsetY: -10
                    },
                    value: {
                        fontSize: '32px',
                        fontWeight: 900,
                        color: '#1F2937',
                        offsetY: 5,
                        formatter: function(val) {
                            return val + '%'
                        }
                    }
                },
                track: {
                    background: '#F3F4F6',
                    strokeWidth: '100%'
                }
            }
        },
        colors: ['#DC2626'],
        labels: ['Target KPI'],
        stroke: {
            lineCap: 'round'
        }
    };
    const kpiChart = new ApexCharts(document.querySelector("#kpiRadialChart"), kpiOptions);
    kpiChart.render();

    // Ticket Status Donut Chart
    const ticketStatusOptions = {
        series: [
            {{ $ticketsActive->where('status', 'Open')->count() }},
            {{ $ticketsActive->where('status', 'Assigned')->count() }},
            {{ $ticketsActive->where('status', 'Resolved')->count() }}
        ],
        chart: {
            type: 'donut',
            height: 280
        },
        labels: ['Open', 'Assigned', 'Resolved'],
        colors: ['#F59E0B', '#3B82F6', '#10B981'],
        dataLabels: {
            enabled: true,
            style: {
                fontSize: '14px',
                fontWeight: 'bold'
            }
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Tiket',
                            fontSize: '14px',
                            fontWeight: 600,
                            color: '#6B7280',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                            }
                        },
                        value: {
                            fontSize: '32px',
                            fontWeight: 900,
                            color: '#1F2937'
                        }
                    }
                }
            }
        },
        legend: {
            position: 'bottom',
            fontSize: '12px',
            fontWeight: 600,
            labels: {
                colors: '#6B7280'
            },
            markers: {
                width: 12,
                height: 12,
                radius: 6
            }
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function(val) {
                    return val + " tiket"
                }
            }
        }
    };
    const statusChart = new ApexCharts(document.querySelector("#ticketStatusChart"), ticketStatusOptions);
    statusChart.render();

    // Live Update Stats (every 30 seconds)
    function startLiveUpdates() {
        let isUpdating = false;
        
        function updateStats() {
            if (isUpdating) return;
            isUpdating = true;
            
            fetch('/dashboard/live-stats')
                .then(response => response.json())
                .then(data => {
                    // You can update stats dynamically here
                    console.log('Live stats updated:', data);
                })
                .catch(error => console.error('Live update error:', error))
                .finally(() => {
                    isUpdating = false;
                });
        }
        
        // Initial update after 5 seconds
        setTimeout(updateStats, 5000);
        
        // Set interval for updates (30 seconds)
        setInterval(updateStats, 30000);
        
        // Update when window gets focus
        window.addEventListener('focus', updateStats);
        
        // Listen for custom events
        window.addEventListener('ticket-created', () => {
            setTimeout(updateStats, 1000);
        });
    }
    
    startLiveUpdates();
});
</script>
@endpush