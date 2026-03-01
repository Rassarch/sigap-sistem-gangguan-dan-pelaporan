@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Daftar Teknisi Lapangan</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola tim teknisi dan monitor ketersediaan</p>
        </div>
        <a href="{{ route('technicians.create') }}" 
           class="inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl font-bold shadow-lg shadow-red-200 transition-all group">
            <i class="fas fa-user-plus text-lg group-hover:scale-110 transition-transform"></i>
            <span>Tambah Teknisi</span>
        </a>
    </div>

    <!-- STATS OVERVIEW -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Total Teknisi</p>
                    <p class="text-3xl font-black text-gray-800 mt-1">{{ $technicians->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Available</p>
                    <p class="text-3xl font-black text-green-600 mt-1">{{ $technicians->where('status_ketersediaan', 'available')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Busy</p>
                    <p class="text-3xl font-black text-orange-600 mt-1">{{ $technicians->where('status_ketersediaan', 'busy')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-spinner text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Offline</p>
                    <p class="text-3xl font-black text-red-600 mt-1">{{ $technicians->where('status_ketersediaan', 'offline')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-power-off text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- SEARCH & FILTERS -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="GET" action="{{ route('technicians.index') }}" class="space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Filter & Pencarian</h3>
                <button type="button" 
                        onclick="document.querySelectorAll('select, input[type=text]').forEach(el => el.value = ''); this.closest('form').submit();"
                        class="text-xs font-semibold text-red-600 hover:text-red-700 transition-colors">
                    <i class="fas fa-redo mr-1"></i> Reset
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                
                <!-- Search -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Cari Teknisi</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Nama, email, plat nomor..."
                               class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Spesialisasi -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Spesialisasi</label>
                    <select name="spesialisasi" 
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <option value="">Semua</option>
                        <option value="PSB" {{ request('spesialisasi') == 'PSB' ? 'selected' : '' }}>PSB</option>
                        <option value="Assurance" {{ request('spesialisasi') == 'Assurance' ? 'selected' : '' }}>Assurance</option>
                        <option value="Maintenance" {{ request('spesialisasi') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <!-- Mitra -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Mitra</label>
                    <select name="mitra" 
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <option value="">Semua</option>
                        <option value="Telkom" {{ request('mitra') == 'Telkom' ? 'selected' : '' }}>Telkom</option>
                        <option value="Famika" {{ request('mitra') == 'Famika' ? 'selected' : '' }}>Famika</option>
                    </select>
                </div>

                <!-- Submit -->
                <div class="flex items-end">
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold transition-all">
                        <i class="fas fa-filter"></i>
                        <span>Filter</span>
                    </button>
                </div>
            </div>

            <!-- Active Filters -->
            @if(request()->hasAny(['search', 'spesialisasi', 'mitra']))
            <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
                <span class="text-xs font-semibold text-gray-500">Filter Aktif:</span>
                @if(request('search'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">
                        "{{ request('search') }}"
                        <a href="{{ route('technicians.index', array_diff_key(request()->query(), ['search' => ''])) }}" class="hover:text-blue-900">×</a>
                    </span>
                @endif
                @if(request('spesialisasi'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-bold">
                        {{ request('spesialisasi') }}
                        <a href="{{ route('technicians.index', array_diff_key(request()->query(), ['spesialisasi' => ''])) }}" class="hover:text-purple-900">×</a>
                    </span>
                @endif
                @if(request('mitra'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                        {{ request('mitra') }}
                        <a href="{{ route('technicians.index', array_diff_key(request()->query(), ['mitra' => ''])) }}" class="hover:text-green-900">×</a>
                    </span>
                @endif
            </div>
            @endif

        </form>
    </div>

    <!-- VIEW TOGGLE -->
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-600">
            Menampilkan <span class="font-bold">{{ $technicians->count() }}</span> teknisi
        </p>
        <div class="flex items-center gap-2 bg-white rounded-xl p-1 shadow-sm border border-gray-200">
            <button class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-bold">
                <i class="fas fa-th-large mr-1"></i> Grid
            </button>
            <button class="px-4 py-2 text-gray-600 hover:bg-gray-50 rounded-lg text-sm font-bold transition-colors">
                <i class="fas fa-list mr-1"></i> List
            </button>
        </div>
    </div>

    <!-- TECHNICIANS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($technicians as $tech)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all group">
            
            <!-- Header -->
            <div class="p-6 bg-gradient-to-br from-gray-50 to-white border-b border-gray-100">
                <div class="flex items-start gap-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($tech->name) }}&background=ef4444&color=fff&size=64&bold=true"
                         class="w-16 h-16 rounded-xl shadow-lg ring-4 ring-white">
                    
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-800 text-lg truncate group-hover:text-red-600 transition-colors">
                            {{ $tech->name }}
                        </h3>
                        <p class="text-xs text-gray-500 font-mono mt-1">{{ $tech->email }}</p>
                        
                        <!-- Status Badge -->
                        @php
                            $statusConfig = [
                                'available' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'fa-circle', 'label' => 'Available'],
                                'busy' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => 'fa-circle-notch', 'label' => 'Busy'],
                                'offline' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'fa-power-off', 'label' => 'Offline'],
                            ];
                            $config = $statusConfig[$tech->status_ketersediaan] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-question', 'label' => 'Unknown'];
                        @endphp
                        
                        <div class="flex items-center gap-2 mt-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $config['bg'] }} {{ $config['text'] }}">
                                <i class="fas {{ $config['icon'] }} {{ $tech->status_ketersediaan == 'busy' ? 'fa-spin' : '' }}"></i>
                                {{ $config['label'] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="p-6 space-y-4">
                
                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">
                            <i class="fas fa-briefcase text-gray-400 mr-1"></i> Spesialisasi
                        </p>
                        <p class="text-sm font-bold text-gray-800">{{ $tech->spesialisasi ?? 'General' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">
                            <i class="fas fa-handshake text-gray-400 mr-1"></i> Mitra
                        </p>
                        <p class="text-sm font-bold text-gray-800">{{ $tech->mitra ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Location & Vehicle -->
                <div class="pt-4 border-t border-gray-100 space-y-2">
                    <div class="flex items-center gap-2 text-sm">
                        <i class="fas fa-map-marker-alt text-red-500"></i>
                        <span class="font-semibold text-gray-700">{{ $tech->wilayah ?? 'Tidak ada wilayah' }}</span>
                    </div>
                    @if($tech->plat_nomor)
                    <div class="flex items-center gap-2 text-sm">
                        <i class="fas fa-motorcycle text-gray-400"></i>
                        <span class="font-mono font-bold text-gray-600">{{ $tech->plat_nomor }}</span>
                    </div>
                    @endif
                </div>

                <!-- Quick Stats (if available) -->
                @if(isset($tech->tickets_count))
                <div class="pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-500 font-semibold">Tiket Aktif:</span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-lg font-bold">{{ $tech->tickets_count ?? 0 }}</span>
                    </div>
                </div>
                @endif

            </div>

            <!-- Actions -->
            <div class="p-4 bg-gray-50 border-t border-gray-100">
                <div class="flex items-center gap-2">
                    
                    <!-- View Details -->
                    <a href="{{ route('technicians.show', $tech->id) }}" 
                       class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-colors">
                        <i class="fas fa-eye"></i>
                        <span>Detail</span>
                    </a>

                    <!-- Quick Actions Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="px-3 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-xl transition-colors">
                            <i class="fas fa-ellipsis-v text-gray-600"></i>
                        </button>
                        
                        <div x-show="open" 
                             x-transition
                             @click.away="open = false"
                             class="absolute right-0 bottom-full mb-2 w-48 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden z-10">
                            
                            <a href="{{ route('technicians.edit', $tech->id) }}" 
                               class="flex items-center gap-3 px-4 py-3 hover:bg-amber-50 text-amber-600 transition-colors">
                                <i class="fas fa-edit"></i>
                                <span class="text-sm font-semibold">Edit</span>
                            </a>
                            
                            @if($tech->no_whatsapp)
                            <a href="https://wa.me/{{ $tech->no_whatsapp }}" 
                               target="_blank"
                               class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 text-green-600 transition-colors">
                                <i class="fab fa-whatsapp"></i>
                                <span class="text-sm font-semibold">WhatsApp</span>
                            </a>
                            @endif
                            
                            <form action="{{ route('technicians.destroy', $tech->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin hapus {{ $tech->name }}?')">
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
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-2xl p-16 text-center border border-gray-200">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Belum Ada Teknisi</h3>
                <p class="text-gray-500 mb-6">Mulai tambahkan teknisi untuk mengelola tim lapangan</p>
                <a href="{{ route('technicians.create') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-colors">
                    <i class="fas fa-plus"></i>
                    Tambah Teknisi Pertama
                </a>
            </div>
        </div>
        @endforelse
    </div>

</div>
@endsection