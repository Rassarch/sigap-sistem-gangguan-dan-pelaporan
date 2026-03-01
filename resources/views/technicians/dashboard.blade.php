@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto min-h-screen bg-gray-50 pb-24" x-data="techDashboard()">
    
    <!-- HEADER -->
    <div class="bg-gradient-to-br from-red-500 to-red-600 text-white p-6 rounded-b-3xl shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fff&color=ef4444&size=56&bold=true"
                     class="w-14 h-14 rounded-2xl shadow-lg border-4 border-white/50">
                <div>
                    <h1 class="text-xl font-black">{{ Auth::user()->name }}</h1>
                    <p class="text-sm text-red-100">{{ Auth::user()->spesialisasi ?? 'Teknisi' }}</p>
                </div>
            </div>
            
            <!-- Status Toggle -->
            <div class="relative" x-data="{ statusMenu: false }">
                <button @click="statusMenu = !statusMenu"
                        class="px-4 py-2 rounded-xl font-bold text-sm shadow-lg transition-all {{ Auth::user()->status_ketersediaan == 'available' ? 'bg-green-500 text-white' : (Auth::user()->status_ketersediaan == 'busy' ? 'bg-orange-500 text-white' : 'bg-gray-500 text-white') }}">
                    <i class="fas {{ Auth::user()->status_ketersediaan == 'available' ? 'fa-circle' : (Auth::user()->status_ketersediaan == 'busy' ? 'fa-circle-notch fa-spin' : 'fa-power-off') }} mr-1"></i>
                    {{ ucfirst(Auth::user()->status_ketersediaan) }}
                </button>
                
                <div x-show="statusMenu"
                     x-transition
                     @click.away="statusMenu = false"
                     class="absolute right-0 top-full mt-2 w-48 bg-white rounded-2xl shadow-2xl overflow-hidden z-10">
                    <form action="{{ route('technician.updateStatus') }}" method="POST">
                        @csrf
                        <button type="submit" name="status" value="available"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-green-50 text-green-600 transition-colors">
                            <i class="fas fa-circle"></i>
                            <span class="font-semibold text-sm">Available</span>
                        </button>
                        <button type="submit" name="status" value="busy"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-orange-50 text-orange-600 transition-colors">
                            <i class="fas fa-circle-notch"></i>
                            <span class="font-semibold text-sm">Busy</span>
                        </button>
                        <button type="submit" name="status" value="offline"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-gray-50 text-gray-600 transition-colors border-t">
                            <i class="fas fa-power-off"></i>
                            <span class="font-semibold text-sm">Offline</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 text-center">
                <p class="text-3xl font-black">{{ $stats['total'] ?? 0 }}</p>
                <p class="text-xs font-semibold text-red-100 mt-1 uppercase">Total</p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 text-center">
                <p class="text-3xl font-black">{{ $stats['active'] ?? 0 }}</p>
                <p class="text-xs font-semibold text-red-100 mt-1 uppercase">Aktif</p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 text-center">
                <p class="text-3xl font-black">{{ $stats['completed'] ?? 0 }}</p>
                <p class="text-xs font-semibold text-red-100 mt-1 uppercase">Selesai</p>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="px-4 py-6 space-y-4">
        
        <!-- Section Header -->
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-black text-gray-800">Tugas Saya</h2>
            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-bold">
                {{ $myTickets->count() }} Tiket
            </span>
        </div>

        <!-- Tickets List -->
        @forelse($myTickets as $ticket)
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
            
            <!-- Header -->
            <div class="p-5 {{ $ticket->is_massal ? 'bg-red-50 border-b-2 border-red-200' : 'bg-gray-50' }}">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex-1">
                        <p class="text-xs text-gray-500 font-mono mb-1">{{ $ticket->no_tiket }}</p>
                        <h3 class="text-lg font-black text-gray-800">{{ $ticket->nama_pelanggan }}</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-map-marker-alt text-red-500 mr-1"></i>
                            {{ $ticket->id_odp }}
                        </p>
                    </div>
                    
                    @if($ticket->is_massal)
                    <div class="px-3 py-1.5 bg-red-500 text-white rounded-xl text-xs font-black uppercase">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Massal
                    </div>
                    @endif
                </div>
            </div>

            <!-- Details -->
            <div class="p-5 space-y-4">
                
                <!-- Issue Type -->
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
                    <p class="text-[10px] uppercase font-bold text-amber-600 tracking-wider mb-1">
                        <i class="fas fa-tools mr-1"></i> Jenis Gangguan
                    </p>
                    <p class="text-sm font-bold text-amber-900">{{ $ticket->jenis_gangguan }}</p>
                </div>

                <!-- Customer Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                    <p class="text-[10px] uppercase font-bold text-blue-600 tracking-wider mb-2">
                        <i class="fas fa-user mr-1"></i> Info Pelanggan
                    </p>
                    <div class="space-y-1 text-sm">
                        <p class="text-gray-700">
                            <span class="font-semibold">ID:</span> {{ $ticket->id_pelanggan }}
                        </p>
                        @if($ticket->no_telepon)
                        <p class="text-gray-700">
                            <span class="font-semibold">Telepon:</span> {{ $ticket->no_telepon }}
                        </p>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-3">
                    
                    <!-- Navigate to Location -->
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $ticket->lat_odp }},{{ $ticket->lng_odp }}"
                       target="_blank"
                       class="flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-blue-200">
                        <i class="fas fa-directions"></i>
                        <span>Navigasi</span>
                    </a>

                    <!-- Call Customer -->
                    @if($ticket->no_telepon)
                    <a href="tel:{{ $ticket->no_telepon }}"
                       class="flex items-center justify-center gap-2 px-4 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-green-200">
                        <i class="fas fa-phone"></i>
                        <span>Hubungi</span>
                    </a>
                    @endif
                </div>

                <!-- Status Update -->
                <div class="pt-4 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Update Status</p>
                    
                    <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            @php
                                $statusButtons = [
                                    ['value' => 'Assigned', 'label' => 'Terima', 'icon' => 'fa-check', 'color' => 'blue'],
                                    ['value' => 'In Progress', 'label' => 'Mulai', 'icon' => 'fa-tools', 'color' => 'orange'],
                                    ['value' => 'Resolved', 'label' => 'Selesai', 'icon' => 'fa-check-circle', 'color' => 'green'],
                                ];
                            @endphp

                            @foreach($statusButtons as $btn)
                            @if($ticket->status != $btn['value'])
                            <button type="submit" 
                                    name="status" 
                                    value="{{ $btn['value'] }}"
                                    class="flex items-center justify-center gap-2 px-4 py-3 bg-{{ $btn['color'] }}-100 hover:bg-{{ $btn['color'] }}-200 text-{{ $btn['color'] }}-700 rounded-xl font-bold text-xs transition-all border-2 border-{{ $btn['color'] }}-300">
                                <i class="fas {{ $btn['icon'] }}"></i>
                                <span>{{ $btn['label'] }}</span>
                            </button>
                            @endif
                            @endforeach
                        </div>

                        <!-- Current Status Display -->
                        <div class="bg-gray-50 rounded-xl p-3 text-center">
                            <p class="text-xs text-gray-500 mb-1">Status Sekarang:</p>
                            <p class="font-black text-gray-800">{{ $ticket->status }}</p>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        @empty
        
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-coffee text-gray-400 text-4xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Tugas</h3>
            <p class="text-gray-500 mb-6">Santai dulu, sistem akan memberitahu kamu<br>jika ada tiket baru!</p>
            
            <div class="flex justify-center gap-3">
                <a href="{{ route('technician.history') }}" 
                   class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold transition-colors">
                    <i class="fas fa-history mr-2"></i>
                    Lihat Riwayat
                </a>
            </div>
        </div>
        @endforelse

    </div>

    <!-- BOTTOM NAVIGATION -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-2xl z-50">
        <div class="max-w-md mx-auto px-6 py-4">
            <div class="flex items-center justify-around">
                
                <a href="{{ route('technician.dashboard') }}" 
                   class="flex flex-col items-center gap-1 {{ request()->routeIs('technician.dashboard') ? 'text-red-600' : 'text-gray-400 hover:text-gray-600' }} transition-colors">
                    <i class="fas fa-home text-xl"></i>
                    <span class="text-xs font-bold">Beranda</span>
                </a>

                <a href="{{ route('technician.history') }}" 
                   class="flex flex-col items-center gap-1 {{ request()->routeIs('technician.history') ? 'text-red-600' : 'text-gray-400 hover:text-gray-600' }} transition-colors">
                    <i class="fas fa-history text-xl"></i>
                    <span class="text-xs font-bold">Riwayat</span>
                </a>

                <a href="{{ route('technician.profile') }}" 
                   class="flex flex-col items-center gap-1 {{ request()->routeIs('technician.profile') ? 'text-red-600' : 'text-gray-400 hover:text-gray-600' }} transition-colors">
                    <i class="fas fa-user text-xl"></i>
                    <span class="text-xs font-bold">Profil</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="flex flex-col items-center gap-1 text-gray-400 hover:text-red-600 transition-colors">
                        <i class="fas fa-sign-out-alt text-xl"></i>
                        <span class="text-xs font-bold">Keluar</span>
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function techDashboard() {
    return {
        init() {
            // Update location every 30 seconds
            this.startLocationTracking();
        },
        
        async startLocationTracking() {
            if ('geolocation' in navigator) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.updateLocation(position.coords.latitude, position.coords.longitude);
                    },
                    (error) => {
                        console.error('Location error:', error);
                    }
                );
                
                // Update every 30 seconds
                setInterval(() => {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.updateLocation(position.coords.latitude, position.coords.longitude);
                        }
                    );
                }, 30000);
            }
        },
        
        async updateLocation(lat, lng) {
            try {
                await fetch('/technician/update-location', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ lat, lng })
                });
            } catch (error) {
                console.error('Location update error:', error);
            }
        }
    }
}
</script>
@endpush
@endsection