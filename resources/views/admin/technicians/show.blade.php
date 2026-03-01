@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <!-- BREADCRUMB -->
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('technicians.index') }}" class="text-gray-500 hover:text-red-600 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Daftar Teknisi
        </a>
        <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
        <span class="text-gray-800 font-semibold">Detail Teknisi</span>
    </div>

    <!-- PROFILE HEADER -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-red-500 to-red-600"></div>
        <div class="px-8 pb-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 -mt-16">
                
                <!-- Profile Info -->
                <div class="flex items-end gap-6">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($technician->name) }}&background=ef4444&color=fff&size=128&bold=true"
                         class="w-32 h-32 rounded-2xl shadow-xl ring-4 ring-white">
                    
                    <div class="pb-2">
                        <h1 class="text-3xl font-black text-gray-800">{{ $technician->name }}</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ $technician->email }}</p>
                        
                        <!-- Status Badge -->
                        @php
                            $statusConfig = [
                                'available' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'fa-circle', 'label' => 'Available'],
                                'busy' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => 'fa-circle-notch fa-spin', 'label' => 'Busy'],
                                'offline' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'fa-power-off', 'label' => 'Offline'],
                            ];
                            $config = $statusConfig[$technician->status_ketersediaan] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-question', 'label' => 'Unknown'];
                        @endphp
                        
                        <div class="flex items-center gap-3 mt-3">
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold {{ $config['bg'] }} {{ $config['text'] }}">
                                <i class="fas {{ $config['icon'] }}"></i>
                                {{ $config['label'] }}
                            </span>
                            
                            <span class="px-3 py-2 bg-gray-100 text-gray-700 rounded-xl text-xs font-bold">
                                <i class="fas fa-star text-amber-500 mr-1"></i>
                                {{ $technician->spesialisasi ?? 'General' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="flex items-center gap-3">
                    @if($technician->no_whatsapp)
                    <a href="https://wa.me/{{ $technician->no_whatsapp }}" 
                       target="_blank"
                       class="px-5 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold transition-colors inline-flex items-center gap-2 shadow-lg shadow-green-200">
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span>WhatsApp</span>
                    </a>
                    @endif
                    
                    <a href="{{ route('technicians.edit', $technician->id) }}" 
                       class="px-5 py-3 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold transition-colors inline-flex items-center gap-2 shadow-lg shadow-amber-200">
                        <i class="fas fa-edit"></i>
                        <span>Edit</span>
                    </a>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="px-4 py-3 bg-gray-200 hover:bg-gray-300 rounded-xl transition-colors">
                            <i class="fas fa-ellipsis-v text-gray-600"></i>
                        </button>
                        
                        <div x-show="open" 
                             x-transition
                             @click.away="open = false"
                             class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden z-10">
                            
                            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 text-blue-600 transition-colors">
                                <i class="fas fa-map-marker-alt"></i>
                                <span class="text-sm font-semibold">Track Lokasi</span>
                            </a>
                            
                            <form action="{{ route('technicians.destroy', $technician->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin hapus {{ $technician->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full flex items-center gap-3 px-4 py-3 hover:bg-red-50 text-red-600 transition-colors border-t border-gray-100">
                                    <i class="fas fa-trash"></i>
                                    <span class="text-sm font-semibold">Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- STATS & DETAILS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- LEFT: Stats & Info -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Performance Stats -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-line text-red-600"></i>
                    Performance Metrics
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-xl">
                        <p class="text-3xl font-black text-blue-600">{{ $technician->tickets->count() ?? 0 }}</p>
                        <p class="text-xs font-semibold text-blue-800 mt-2 uppercase">Total Tiket</p>
                    </div>

                    <div class="text-center p-4 bg-green-50 rounded-xl">
                        <p class="text-3xl font-black text-green-600">{{ $technician->tickets->where('status', 'Resolved')->count() ?? 0 }}</p>
                        <p class="text-xs font-semibold text-green-800 mt-2 uppercase">Resolved</p>
                    </div>

                    <div class="text-center p-4 bg-orange-50 rounded-xl">
                        <p class="text-3xl font-black text-orange-600">{{ $technician->tickets->whereIn('status', ['Open', 'Assigned'])->count() ?? 0 }}</p>
                        <p class="text-xs font-semibold text-orange-800 mt-2 uppercase">Aktif</p>
                    </div>

                    <div class="text-center p-4 bg-purple-50 rounded-xl">
                        <p class="text-3xl font-black text-purple-600">
                            {{ $technician->tickets->count() > 0 ? round(($technician->tickets->where('status', 'Resolved')->count() / $technician->tickets->count()) * 100) : 0 }}%
                        </p>
                        <p class="text-xs font-semibold text-purple-800 mt-2 uppercase">Success Rate</p>
                    </div>
                </div>
            </div>

            <!-- Assigned Tickets -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-ticket-alt text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Tiket yang Ditangani</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Aktif dan terbaru</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm font-bold">
                        {{ $technician->tickets->whereIn('status', ['Open', 'Assigned'])->count() }} Aktif
                    </span>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($technician->tickets->sortByDesc('created_at')->take(5) as $ticket)
                    <div class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono font-bold text-sm text-gray-800">{{ $ticket->no_tiket }}</span>
                                    @php
                                        $ticketStatusConfig = [
                                            'Open' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
                                            'Assigned' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
                                            'Resolved' => ['bg' => 'bg-green-100', 'text' => 'text-green-700'],
                                        ];
                                        $tConfig = $ticketStatusConfig[$ticket->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                                    @endphp
                                    <span class="px-2 py-1 rounded-lg text-xs font-bold {{ $tConfig['bg'] }} {{ $tConfig['text'] }}">
                                        {{ $ticket->status }}
                                    </span>
                                </div>
                                <p class="text-sm font-semibold text-gray-700 mt-1">{{ $ticket->nama_pelanggan }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-map-marker-alt text-red-500 mr-1"></i>
                                    {{ $ticket->id_odp }} • {{ $ticket->jenis_gangguan }}
                                </p>
                            </div>
                            <a href="{{ route('ticket.track', $ticket->tracking_code) }}" 
                               target="_blank"
                               class="ml-4 p-2 hover:bg-blue-50 rounded-lg transition-colors">
                                <i class="fas fa-external-link-alt text-blue-600"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                        </div>
                        <p class="text-gray-500 font-semibold">Belum ada tiket yang ditangani</p>
                        <p class="text-gray-400 text-sm mt-1">Assign tiket baru dari dashboard</p>
                    </div>
                    @endforelse
                </div>

                @if($technician->tickets->count() > 5)
                <div class="p-4 bg-gray-50 border-t border-gray-100 text-center">
                    <a href="{{ route('tickets.index', ['teknisi_id' => $technician->id]) }}" 
                       class="text-sm font-bold text-red-600 hover:text-red-700 transition-colors">
                        Lihat Semua Tiket ({{ $technician->tickets->count() }})
                        <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                @endif
            </div>

        </div>

        <!-- RIGHT: Details & Info -->
        <div class="space-y-6">
            
            <!-- Personal Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-6 flex items-center gap-2">
                    <i class="fas fa-info-circle text-gray-400"></i>
                    Informasi Detail
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">
                            <i class="fas fa-briefcase text-gray-400 mr-1"></i> Spesialisasi
                        </p>
                        <p class="text-sm font-bold text-gray-800">{{ $technician->spesialisasi ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">
                            <i class="fas fa-handshake text-gray-400 mr-1"></i> Mitra
                        </p>
                        <p class="text-sm font-bold text-gray-800">{{ $technician->mitra ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> Wilayah
                        </p>
                        <p class="text-sm font-bold text-gray-800">{{ $technician->wilayah ?? '-' }}</p>
                    </div>

                    @if($technician->plat_nomor)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">
                            <i class="fas fa-motorcycle text-gray-400 mr-1"></i> Plat Nomor
                        </p>
                        <p class="text-sm font-mono font-black text-gray-800">{{ $technician->plat_nomor }}</p>
                    </div>
                    @endif

                    @if($technician->no_whatsapp)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">
                            <i class="fab fa-whatsapp text-gray-400 mr-1"></i> WhatsApp
                        </p>
                        <a href="https://wa.me/{{ $technician->no_whatsapp }}" 
                           target="_blank"
                           class="text-sm font-bold text-green-600 hover:text-green-700 transition-colors">
                            +62{{ $technician->no_whatsapp }}
                            <i class="fas fa-external-link-alt text-xs ml-1"></i>
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Location Map (if coordinates available) -->
            @if($technician->lat_now && $technician->lng_now)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-4 flex items-center gap-2">
                    <i class="fas fa-map text-red-600"></i>
                    Lokasi Terakhir
                </h3>

                <div id="tech-map" class="h-64 rounded-xl overflow-hidden border border-gray-200"></div>
                
                <p class="text-xs text-gray-500 mt-3 italic flex items-center gap-1">
                    <i class="fas fa-clock"></i>
                    Update terakhir: {{ $technician->updated_at->diffForHumans() }}
                </p>
            </div>

            @push('scripts')
            <script>
                // Initialize Leaflet Map for technician location
                var techMap = L.map('tech-map').setView([{{ $technician->lat_now }}, {{ $technician->lng_now }}], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(techMap);
                
                var techMarker = L.marker([{{ $technician->lat_now }}, {{ $technician->lng_now }}]).addTo(techMap);
                techMarker.bindPopup("<b>{{ $technician->name }}</b><br>{{ $technician->wilayah }}").openPopup();
            </script>
            @endpush
            @endif

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-2xl border border-red-200 p-6">
                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-4 flex items-center gap-2">
                    <i class="fas fa-bolt text-red-600"></i>
                    Quick Stats
                </h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-700">Bergabung:</span>
                        <span class="text-sm font-bold text-gray-900">{{ $technician->created_at->format('d M Y') }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-700">Aktif Sejak:</span>
                        <span class="text-sm font-bold text-gray-900">{{ $technician->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-700">Last Update:</span>
                        <span class="text-sm font-bold text-gray-900">{{ $technician->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- BACK BUTTON -->
    <div class="flex justify-center">
        <a href="{{ route('technicians.index') }}" 
           class="px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold transition-colors inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar Teknisi
        </a>
    </div>

</div>
@endsection