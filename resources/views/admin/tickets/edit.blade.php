@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <!-- BREADCRUMB -->
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('tickets.index') }}" class="text-gray-500 hover:text-red-600 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Semua Tiket
        </a>
        <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
        <span class="text-gray-800 font-semibold">Edit Tiket</span>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-200">
                        <i class="fas fa-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-gray-800">Edit Tiket</h1>
                        <p class="text-sm text-gray-500 mt-1">
                            <span class="font-mono font-bold">{{ $ticket->no_tiket }}</span> • 
                            Dibuat {{ $ticket->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                
                <!-- Status Badge -->
                @php
                    $statusConfig = [
                        'Open' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => 'fa-clock'],
                        'Assigned' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'fa-user-check'],
                        'In Progress' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'fa-spinner'],
                        'Resolved' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'fa-check-circle'],
                    ];
                    $config = $statusConfig[$ticket->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-question'];
                @endphp
                <div class="flex items-center gap-2 px-4 py-2 {{ $config['bg'] }} {{ $config['text'] }} rounded-xl">
                    <i class="fas {{ $config['icon'] }}"></i>
                    <span class="font-bold text-sm">{{ $ticket->status }}</span>
                </div>
            </div>
        </div>

        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST" class="p-6 space-y-8">
            @csrf
            @method('PUT')
            
            <!-- INFORMASI TIKET -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Info Card 1 -->
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-hashtag text-white"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-blue-600 uppercase">No Tiket</p>
                            <p class="text-sm font-black text-blue-900 font-mono">{{ $ticket->no_tiket }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Card 2 -->
                <div class="bg-purple-50 rounded-xl p-4 border border-purple-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-qrcode text-white"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-purple-600 uppercase">Tracking Code</p>
                            <p class="text-sm font-black text-purple-900 font-mono">{{ $ticket->tracking_code }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Card 3 -->
                <div class="bg-green-50 rounded-xl p-4 border border-green-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar text-white"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-green-600 uppercase">Tanggal Lapor</p>
                            <p class="text-sm font-black text-green-900">{{ $ticket->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- FORM SECTIONS -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- LEFT: Data Pelanggan -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-3 border-b border-gray-200">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 uppercase text-sm tracking-wide">Data Pelanggan</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-id-card text-gray-400 mr-1"></i> ID Pelanggan
                        </label>
                        <input type="text" 
                               name="id_pelanggan" 
                               value="{{ $ticket->id_pelanggan }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-user-circle text-gray-400 mr-1"></i> Nama Pelanggan
                        </label>
                        <input type="text" 
                               name="nama_pelanggan" 
                               value="{{ $ticket->nama_pelanggan }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> ID ODP
                        </label>
                        <input type="text" 
                               name="id_odp" 
                               value="{{ $ticket->id_odp }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold uppercase focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-exclamation-triangle text-gray-400 mr-1"></i> Jenis Gangguan
                        </label>
                        <input type="text" 
                               name="jenis_gangguan" 
                               value="{{ $ticket->jenis_gangguan }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>
                </div>

                <!-- RIGHT: Status & Details -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-3 border-b border-gray-200">
                        <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tasks text-amber-600"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 uppercase text-sm tracking-wide">Status & Progress</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-flag text-gray-400 mr-1"></i> Status Gangguan
                        </label>
                        <select name="status" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                            <option value="Open" {{ $ticket->status == 'Open' ? 'selected' : '' }}>
                                🟠 Open - Menunggu Penugasan
                            </option>
                            <option value="Assigned" {{ $ticket->status == 'Assigned' ? 'selected' : '' }}>
                                🔵 Assigned - Teknisi Ditugaskan
                            </option>
                            <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>
                                🔵 In Progress - Sedang Dikerjakan
                            </option>
                            <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>
                                🟢 Resolved - Selesai
                            </option>
                        </select>
                    </div>

                    <!-- Assigned Technician Info (if exists) -->
                    @if($ticket->teknisi_id)
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user-shield text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-green-600 uppercase">Teknisi Assigned</p>
                                <p class="text-sm font-bold text-green-900">{{ $ticket->teknisi->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        @if($ticket->teknisi)
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <p class="text-green-600 font-semibold">Wilayah:</p>
                                <p class="text-green-900 font-bold">{{ $ticket->teknisi->wilayah }}</p>
                            </div>
                            <div>
                                <p class="text-green-600 font-semibold">Spesialisasi:</p>
                                <p class="text-green-900 font-bold">{{ $ticket->teknisi->spesialisasi ?? 'Generalist' }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                        <div class="flex items-center gap-2 text-orange-700">
                            <i class="fas fa-info-circle"></i>
                            <p class="text-sm font-semibold">Belum ada teknisi yang ditugaskan</p>
                        </div>
                    </div>
                    @endif

                    <!-- Massive Outage Flag -->
                    @if($ticket->is_massal)
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center animate-pulse">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-red-600 uppercase">⚠ Massive Outage</p>
                                <p class="text-sm font-bold text-red-900">Tiket ini bagian dari gangguan massal</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Tracking Link -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-blue-600 uppercase mb-1">Public Tracking</p>
                                <p class="text-xs text-blue-800">Bagikan link ini ke pelanggan</p>
                            </div>
                            <a href="{{ route('ticket.track', $ticket->tracking_code) }}" 
                               target="_blank"
                               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition-colors inline-flex items-center gap-2">
                                <i class="fas fa-external-link-alt"></i>
                                Buka
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- TIMELINE (if you have logs/history) -->
            @if(isset($ticket->logs) && $ticket->logs->count() > 0)
            <div class="border-t border-gray-200 pt-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center">
                        <i class="fas fa-history text-white"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 uppercase text-sm tracking-wide">Riwayat Aktivitas</h3>
                </div>

                <div class="space-y-3">
                    @foreach($ticket->logs as $log)
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                            <div class="w-0.5 h-full bg-gray-200"></div>
                        </div>
                        <div class="pb-6">
                            <p class="text-sm font-semibold text-gray-800">{{ $log->action }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- ACTION BUTTONS -->
            <div class="pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit"
                            class="flex-1 flex items-center justify-center gap-3 bg-amber-500 hover:bg-amber-600 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-amber-200 transition-all group">
                        <i class="fas fa-save text-xl"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('tickets.index') }}"
                       class="sm:w-auto px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold text-center transition-colors">
                        Batal
                    </a>
                </div>
            </div>

        </form>
    </div>

    <!-- DANGER ZONE -->
    <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-6">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-white"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-red-900 mb-2">Danger Zone</h4>
                <p class="text-sm text-red-700 mb-4">Penghapusan tiket bersifat permanen dan tidak dapat dibatalkan. Semua data terkait akan hilang.</p>
                <form action="{{ route('tickets.destroy', $ticket->id) }}" 
                      method="POST" 
                      onsubmit="return confirm('⚠️ PERINGATAN!\n\nYakin ingin menghapus tiket {{ $ticket->no_tiket }}?\n\nTindakan ini tidak dapat dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-colors inline-flex items-center gap-2">
                        <i class="fas fa-trash"></i>
                        Hapus Tiket Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection