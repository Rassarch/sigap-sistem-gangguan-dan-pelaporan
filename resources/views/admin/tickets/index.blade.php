@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Semua Tiket Gangguan</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola dan monitor seluruh laporan gangguan</p>
        </div>
        <a href="{{ route('tickets.create') }}" 
           class="inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl font-bold shadow-lg shadow-red-200 transition-all group">
            <i class="fas fa-plus-circle text-lg group-hover:rotate-90 transition-transform"></i>
            <span>Tambah Tiket</span>
        </a>
    </div>

    <!-- STATS OVERVIEW -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Total Tiket</p>
                    <p class="text-2xl font-black text-gray-800 mt-1">{{ $tickets->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-ticket-alt text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Open</p>
                    <p class="text-2xl font-black text-orange-600 mt-1">{{ $tickets->where('status', 'Open')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-orange-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">In Progress</p>
                    <p class="text-2xl font-black text-blue-600 mt-1">{{ $tickets->where('status', 'Assigned')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-spinner text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Resolved</p>
                    <p class="text-2xl font-black text-green-600 mt-1">{{ $tickets->where('status', 'Resolved')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="GET" action="{{ route('tickets.index') }}" class="space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Filter Tiket</h3>
                <button type="button" 
                        onclick="document.querySelectorAll('select').forEach(s => s.selectedIndex = 0); this.closest('form').submit();"
                        class="text-xs font-semibold text-red-600 hover:text-red-700 transition-colors">
                    <i class="fas fa-redo mr-1"></i> Reset Filter
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Jenis Gangguan -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Jenis Gangguan</label>
                    <select name="jenis_gangguan" 
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                        <option value="">Semua Layanan</option>
                        @foreach($jenis_gangguan as $jg)
                            <option value="{{ $jg }}" {{ request('jenis_gangguan') == $jg ? 'selected' : '' }}>
                                {{ $jg }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Wilayah -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Wilayah</label>
                    <select name="wilayah" 
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                        <option value="">Semua Wilayah</option>
                        @foreach($wilayahList as $w)
                            <option value="{{ $w }}" {{ request('wilayah') == $w ? 'selected' : '' }}>
                                {{ $w }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Status</label>
                    <select name="status" 
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                        <option value="">Semua Status</option>
                        @foreach($statusList as $s)
                            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit Button -->
                <div class="flex items-end">
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold shadow-sm hover:shadow-md transition-all">
                        <i class="fas fa-filter"></i>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </div>

            <!-- Active Filters Display -->
            @if(request()->hasAny(['jenis_gangguan', 'wilayah', 'status']))
            <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
                <span class="text-xs font-semibold text-gray-500">Filter Aktif:</span>
                @if(request('jenis_gangguan'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">
                        {{ request('jenis_gangguan') }}
                        <a href="{{ route('tickets.index', array_diff_key(request()->query(), ['jenis_gangguan' => ''])) }}" class="hover:text-blue-900">×</a>
                    </span>
                @endif
                @if(request('wilayah'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-bold">
                        {{ request('wilayah') }}
                        <a href="{{ route('tickets.index', array_diff_key(request()->query(), ['wilayah' => ''])) }}" class="hover:text-purple-900">×</a>
                    </span>
                @endif
                @if(request('status'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                        {{ request('status') }}
                        <a href="{{ route('tickets.index', array_diff_key(request()->query(), ['status' => ''])) }}" class="hover:text-green-900">×</a>
                    </span>
                @endif
            </div>
            @endif

        </form>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Table Header -->
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-list text-red-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-sm">Daftar Tiket</h3>
                    <p class="text-xs text-gray-500">Menampilkan {{ $tickets->count() }} dari {{ $tickets->total() }} tiket</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <button class="p-2.5 hover:bg-gray-50 rounded-lg transition-colors" title="Export Excel">
                    <i class="fas fa-file-excel text-green-600"></i>
                </button>
                <button class="p-2.5 hover:bg-gray-50 rounded-lg transition-colors" title="Print">
                    <i class="fas fa-print text-gray-600"></i>
                </button>
            </div>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                Waktu
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-hashtag text-gray-400"></i>
                                No Tiket
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-user text-gray-400"></i>
                                Pelanggan
                            </div>
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center justify-center gap-2">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                                ODP
                            </div>
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tickets as $ticket)
                    <tr class="{{ $ticket->is_massal ? 'bg-red-50/30' : 'hover:bg-gray-50' }} transition-colors">
                        
                        <!-- Waktu -->
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-xs font-semibold text-gray-700">{{ $ticket->created_at->format('d M Y') }}</span>
                                <span class="text-xs text-gray-400">{{ $ticket->created_at->format('H:i') }} WIB</span>
                            </div>
                        </td>

                        <!-- No Tiket -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @if($ticket->is_massal)
                                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse" title="Massive Outage"></span>
                                @endif
                                <span class="font-mono text-sm font-bold text-gray-800">{{ $ticket->no_tiket }}</span>
                            </div>
                        </td>

                        <!-- Pelanggan -->
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-semibold text-sm text-gray-800">{{ $ticket->nama_pelanggan }}</p>
                                <p class="text-xs text-gray-500 font-mono">{{ $ticket->id_pelanggan }}</p>
                            </div>
                        </td>

                        <!-- ODP -->
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-3 py-1 {{ $ticket->is_massal ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }} rounded-lg font-black text-sm">
                                {{ $ticket->id_odp }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusConfig = [
                                    'Open' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => 'fa-clock'],
                                    'Assigned' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'fa-user-check'],
                                    'In Progress' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'fa-spinner'],
                                    'Resolved' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'fa-check-circle'],
                                ];
                                $config = $statusConfig[$ticket->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-question'];
                            @endphp
                            
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold uppercase {{ $config['bg'] }} {{ $config['text'] }}">
                                <i class="fas {{ $config['icon'] }}"></i>
                                {{ $ticket->status }}
                            </span>
                        </td>

                        <!-- Aksi -->
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-1">
                                
                                <!-- Track Button -->
                                <a href="{{ route('ticket.track', $ticket->tracking_code) }}" 
                                   target="_blank" 
                                   class="p-2.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors group"
                                   title="Tracking Page">
                                    <i class="fas fa-external-link-alt text-sm group-hover:scale-110 transition-transform"></i>
                                </a>

                                <!-- Edit Button -->
                                <a href="{{ route('tickets.edit', $ticket->id) }}" 
                                   class="p-2.5 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors group"
                                   title="Edit Tiket">
                                    <i class="fas fa-edit text-sm group-hover:scale-110 transition-transform"></i>
                                </a>

                                <!-- Delete Button -->
                                <form action="{{ route('tickets.destroy', $ticket->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus tiket {{ $ticket->no_tiket }}?')"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors group"
                                            title="Hapus Tiket">
                                        <i class="fas fa-trash text-sm group-hover:scale-110 transition-transform"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                                </div>
                                <p class="text-gray-600 font-semibold text-lg">Tidak ada tiket ditemukan</p>
                                <p class="text-gray-400 text-sm mt-2">Coba ubah filter atau tambah tiket baru</p>
                                <a href="{{ route('tickets.create') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold transition-colors">
                                    <i class="fas fa-plus"></i>
                                    Tambah Tiket Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($tickets->hasPages())
        <div class="p-6 border-t border-gray-100">
            {{ $tickets->links() }}
        </div>
        @endif

    </div>

</div>
@endsection