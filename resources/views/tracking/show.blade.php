@extends('layouts.public')

@section('title', 'Status Perbaikan - ' . $ticket->no_tiket)

@section('content')
<div class="max-w-md mx-auto px-4 pb-10 slide-up" x-data="trackingApp()">
    
    <!-- STATUS BADGE -->
    <div class="flex justify-center mb-6">
        <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full shadow-lg {{ $ticket->is_massal ? 'bg-red-500 text-white' : 'bg-blue-500 text-white' }}">
            <i class="fas {{ $ticket->is_massal ? 'fa-exclamation-triangle' : 'fa-home' }} text-lg"></i>
            <span class="text-sm font-black uppercase tracking-wide">
                {{ $ticket->is_massal ? 'Gangguan Massal' : 'Kunjungan Teknisi' }}
            </span>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
        
        <!-- HEADER -->
        <div class="px-8 pt-8 pb-6 bg-gradient-to-br from-gray-50 to-white">
            <h1 class="text-3xl font-black text-gray-800 mb-2">Status Perbaikan</h1>
            <div class="flex items-center gap-3 text-sm">
                <span class="px-3 py-1.5 bg-gray-100 rounded-lg font-mono font-bold text-gray-700">
                    {{ $ticket->no_tiket }}
                </span>
                <span class="text-gray-400">•</span>
                <span class="font-semibold text-gray-600">ODP {{ $ticket->id_odp }}</span>
            </div>
        </div>

        <!-- STATUS TIMELINE -->
        <div class="px-8 py-6 bg-gray-50 border-y border-gray-100">
            <div class="flex items-center justify-between relative">
                <!-- Timeline Line -->
                <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200 rounded-full">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-green-500 rounded-full transition-all duration-500" 
                         style="width: {{ $ticket->status == 'Open' ? '0%' : ($ticket->status == 'Assigned' ? '33%' : ($ticket->status == 'In Progress' ? '66%' : '100%')) }}">
                    </div>
                </div>

                <!-- Timeline Steps -->
                @php
                    $steps = [
                        ['status' => 'Open', 'label' => 'Diterima', 'icon' => 'fa-check'],
                        ['status' => 'Assigned', 'label' => 'Teknisi Ditugaskan', 'icon' => 'fa-user'],
                        ['status' => 'In Progress', 'label' => 'Sedang Dikerjakan', 'icon' => 'fa-tools'],
                        ['status' => 'Resolved', 'label' => 'Selesai', 'icon' => 'fa-check-circle'],
                    ];
                    
                    $currentIndex = collect($steps)->search(fn($s) => $s['status'] == $ticket->status);
                @endphp

                @foreach($steps as $index => $step)
                <div class="flex flex-col items-center relative z-10">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center mb-2 transition-all {{ $index <= $currentIndex ? 'bg-gradient-to-br from-blue-500 to-green-500 text-white shadow-lg' : 'bg-white border-2 border-gray-300 text-gray-400' }}">
                        <i class="fas {{ $step['icon'] }} {{ $index <= $currentIndex ? 'animate-pulse' : '' }}"></i>
                    </div>
                    <p class="text-[9px] font-bold text-center {{ $index <= $currentIndex ? 'text-gray-700' : 'text-gray-400' }} max-w-[60px]">
                        {{ $step['label'] }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- CONTENT -->
        <div class="p-8">
            @if($ticket->is_massal || $ticket->isNetworkIssue())
                <!-- MASSIVE OUTAGE / NETWORK ISSUE -->
                <div class="space-y-6">
                    
                    <!-- Alert Card -->
                    <div class="relative p-6 bg-gradient-to-br from-red-50 to-orange-50 rounded-2xl border-2 border-red-200 overflow-hidden">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-red-500 opacity-10 rounded-full"></div>
                        <div class="relative z-10">
                            <div class="flex items-start gap-4 mb-3">
                                <div class="w-12 h-12 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-red-900 font-black text-lg">Gangguan Infrastruktur</h3>
                                    <p class="text-red-700 text-sm mt-1 leading-relaxed">
                                        Infrastruktur utama di area <strong>{{ $ticket->id_odp }}</strong> sedang dalam perbaikan intensif oleh tim teknis kami.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Indicator -->
                    <div class="space-y-4">
                        <div class="flex justify-between items-end">
                            <span class="text-gray-700 font-bold text-sm">Estimasi Progress</span>
                            <span class="text-orange-600 font-black text-2xl" x-text="progress + '%'"></span>
                        </div>
                        <div class="h-5 w-full bg-gray-100 rounded-full overflow-hidden shadow-inner">
                            <div class="h-full bg-gradient-to-r from-orange-400 via-red-500 to-red-600 rounded-full transition-all duration-1000 flex items-center justify-end pr-2"
                                 :style="`width: ${progress}%`">
                                <div class="w-3 h-3 bg-white rounded-full shadow-lg pulse-dot"></div>
                            </div>
                        </div>
                        <div class="flex justify-between text-[10px] font-bold uppercase tracking-wider">
                            <span class="text-orange-600">Analisis</span>
                            <span class="text-orange-600">Perbaikan</span>
                            <span class="text-gray-400">Selesai</span>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-info-circle text-blue-600 text-lg mt-0.5"></i>
                            <div>
                                <h4 class="font-bold text-blue-900 text-sm mb-1">Informasi Penting</h4>
                                <p class="text-blue-700 text-xs leading-relaxed">
                                    Tim teknisi infrastruktur sudah bekerja di lokasi. Anda <strong>tidak perlu melakukan apa-apa</strong>. Kami akan memberitahu Anda setelah perbaikan selesai.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            @else
                <!-- HOME VISIT (TECHNICIAN TRACKING) -->
                <div class="space-y-6">
                    
                    <!-- Map Card -->
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-100 to-indigo-100 rounded-3xl blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                        <div class="relative rounded-2xl overflow-hidden border-4 border-white shadow-xl">
                            <div id="map" class="w-full h-72"></div>

                            <!-- ETA Overlay -->
                            <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-md p-4 rounded-2xl shadow-2xl border border-white/50">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mb-1">
                                            <i class="fas fa-clock mr-1"></i> Estimasi Kedatangan
                                        </p>
                                        <p class="text-lg font-black text-gray-800" x-text="eta">
                                            {{ $ticket->estimatedArrivalText() }}
                                        </p>
                                    </div>
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center animate-pulse">
                                        <i class="fas fa-motorcycle text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Technician Card -->
                    @if($ticket->teknisi)
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center gap-5">
                            <div class="relative">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($ticket->teknisi->name) }}&background=ef4444&color=fff&size=80&bold=true" 
                                     class="w-20 h-20 rounded-2xl shadow-lg border-4 border-white">
                                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 rounded-full border-4 border-white pulse-dot"></div>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-black text-gray-800 text-lg mb-1">{{ $ticket->teknisi->name }}</h4>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-xs bg-gray-100 px-3 py-1 rounded-lg border border-gray-200 font-bold text-gray-700">
                                        <i class="fas fa-motorcycle mr-1"></i> {{ $ticket->teknisi->plat_nomor ?? 'N/A' }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1 text-xs text-gray-600">
                                    <i class="fas fa-briefcase text-gray-400"></i>
                                    <span class="font-semibold">{{ $ticket->teknisi->spesialisasi ?? 'Teknisi' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Button -->
                    @if($ticket->teknisi->no_whatsapp)
                    <a href="https://wa.me/62{{ $ticket->teknisi->no_whatsapp }}" 
                       target="_blank"
                       class="flex items-center justify-center gap-3 w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white py-5 rounded-2xl font-bold shadow-xl shadow-green-200 transition-all transform active:scale-95">
                        <i class="fab fa-whatsapp text-2xl"></i>
                        <span class="text-lg">Hubungi Teknisi</span>
                    </a>
                    @endif
                    @endif

                    <!-- Issue Details -->
                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-tools text-white"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-amber-900 text-sm mb-1">Jenis Gangguan</h4>
                                <p class="text-amber-800 font-semibold">{{ $ticket->jenis_gangguan }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            @endif
        </div>

        <!-- FOOTER -->
        <div class="bg-gray-50 px-8 py-6 border-t border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Update Terakhir</p>
                    <p class="text-sm font-semibold text-gray-600" x-text="lastUpdate">
                        {{ $ticket->updated_at->diffForHumans() }}
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <div class="w-2 h-2 bg-green-500 rounded-full pulse-dot"></div>
                    <span class="font-bold text-gray-600">Auto-refresh aktif</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Help Card -->
    <div class="mt-6 bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-question-circle text-blue-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-800 mb-2">Butuh Bantuan?</h4>
                <p class="text-sm text-gray-600 mb-3">Jika ada pertanyaan atau kendala, hubungi customer service kami:</p>
                <a href="tel:147" class="inline-flex items-center gap-2 px-5 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold text-sm transition-colors">
                    <i class="fas fa-phone"></i>
                    Hubungi 147
                </a>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function trackingApp() {
    return {
        eta: '{{ $ticket->estimatedArrivalText() }}',
        lastUpdate: '{{ $ticket->updated_at->diffForHumans() }}',
        progress: {{ $ticket->is_massal ? '75' : '0' }},
        map: null,
        techMarker: null,
        odpMarker: null,
        
        init() {
            @if(!$ticket->is_massal && !$ticket->isNetworkIssue())
            this.initMap();
            @endif
            this.startAutoRefresh();
        },
        
        initMap() {
            const odpLat = {{ $ticket->lat_odp ?? '-5.1158' }};
            const odpLng = {{ $ticket->lng_odp ?? '105.3069' }};
            
            this.map = L.map('map').setView([odpLat, odpLng], 14);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(this.map);
            
            // ODP Marker (Customer Location)
            const odpIcon = L.divIcon({
                html: '<div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center shadow-lg border-4 border-white"><i class="fas fa-home text-white"></i></div>',
                className: 'custom-marker',
                iconSize: [40, 40],
                iconAnchor: [20, 40]
            });
            
            this.odpMarker = L.marker([odpLat, odpLng], { icon: odpIcon })
                .addTo(this.map)
                .bindPopup('<strong>Lokasi Anda</strong><br>{{ $ticket->nama_pelanggan }}');
            
            // Technician Marker (if available)
            @if($ticket->teknisi && $ticket->teknisi->lat_now && $ticket->teknisi->lng_now)
            const techLat = {{ $ticket->teknisi->lat_now }};
            const techLng = {{ $ticket->teknisi->lng_now }};
            
            const techIcon = L.divIcon({
                html: '<div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center shadow-xl border-4 border-white pulse-dot"><i class="fas fa-motorcycle text-white text-lg"></i></div>',
                className: 'custom-marker',
                iconSize: [48, 48],
                iconAnchor: [24, 48]
            });
            
            this.techMarker = L.marker([techLat, techLng], { icon: techIcon })
                .addTo(this.map)
                .bindPopup('<strong>Teknisi</strong><br>{{ $ticket->teknisi->name }}');
            
            // Draw route line
            const latlngs = [[techLat, techLng], [odpLat, odpLng]];
            L.polyline(latlngs, {
                color: '#3B82F6',
                weight: 4,
                opacity: 0.7,
                dashArray: '10, 10'
            }).addTo(this.map);
            
            // Fit bounds to show both markers
            const bounds = L.latLngBounds([
                [odpLat, odpLng],
                [techLat, techLng]
            ]);
            this.map.fitBounds(bounds, { padding: [50, 50] });
            @endif
        },
        
        startAutoRefresh() {
            setInterval(() => {
                this.refreshData();
            }, 15000); // Refresh every 15 seconds
        },
        
        async refreshData() {
            try {
                const response = await fetch('/track/{{ $ticket->tracking_code }}/status');
                const data = await response.json();
                
                // Update ETA
                this.eta = data.eta;
                this.lastUpdate = 'Baru saja';
                
                // Update technician marker position
                if (data.tech_lat && data.tech_lng && this.techMarker) {
                    const newLatLng = L.latLng(data.tech_lat, data.tech_lng);
                    this.techMarker.setLatLng(newLatLng);
                    
                    // Update route line
                    this.map.eachLayer(layer => {
                        if (layer instanceof L.Polyline) {
                            layer.setLatLngs([
                                [data.tech_lat, data.tech_lng],
                                [{{ $ticket->lat_odp }}, {{ $ticket->lng_odp }}]
                            ]);
                        }
                    });
                }
                
                // Update progress for massive outage
                if (data.progress) {
                    this.progress = data.progress;
                }
                
            } catch (error) {
                console.error('Refresh error:', error);
            }
        }
    }
}
</script>

<style>
    .custom-marker {
        background: none;
        border: none;
    }
</style>
@endpush
@endsection