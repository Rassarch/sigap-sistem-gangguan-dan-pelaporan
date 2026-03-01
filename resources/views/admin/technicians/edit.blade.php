@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- BREADCRUMB -->
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('technicians.index') }}" class="text-gray-500 hover:text-red-600 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Daftar Teknisi
        </a>
        <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
        <span class="text-gray-800 font-semibold">Edit Teknisi</span>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($technician->name) }}&background=ef4444&color=fff&size=56&bold=true"
                         class="w-14 h-14 rounded-xl shadow-lg">
                    <div>
                        <h1 class="text-2xl font-black text-gray-800">Edit Data Teknisi</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ $technician->name }}</p>
                    </div>
                </div>
                
                <!-- Status Badge -->
                @php
                    $statusConfig = [
                        'available' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'fa-circle'],
                        'busy' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => 'fa-circle-notch fa-spin'],
                        'offline' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'fa-power-off'],
                    ];
                    $config = $statusConfig[$technician->status_ketersediaan] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-question'];
                @endphp
                <div class="flex items-center gap-2 px-4 py-2 {{ $config['bg'] }} {{ $config['text'] }} rounded-xl">
                    <i class="fas {{ $config['icon'] }}"></i>
                    <span class="font-bold text-sm">{{ ucfirst($technician->status_ketersediaan) }}</span>
                </div>
            </div>
        </div>

        <form action="{{ route('technicians.update', $technician->id) }}" method="POST" class="p-6 space-y-8">
            @csrf
            @method('PATCH')
            
            <!-- ACCOUNT INFO -->
            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-200">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user text-blue-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 uppercase text-sm tracking-wide">Informasi Akun</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-id-badge text-gray-400 mr-1"></i> Nama Lengkap
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $technician->name) }}"
                               required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-gray-400 mr-1"></i> Email
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               value="{{ old('email', $technician->email) }}"
                               required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>

                </div>

                <!-- Password Update -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-key text-yellow-600 mt-1"></i>
                        <div class="flex-1">
                            <h4 class="font-bold text-yellow-900 text-sm mb-2">Update Password (Opsional)</h4>
                            <p class="text-xs text-yellow-700 mb-3">Biarkan kosong jika tidak ingin mengubah password</p>
                            <input type="password" 
                                   name="password" 
                                   class="w-full px-4 py-2.5 bg-white border border-yellow-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                   placeholder="Password baru (minimal 8 karakter)">
                        </div>
                    </div>
                </div>
            </div>

            <!-- WORK DETAILS -->
            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-200">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-briefcase text-purple-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 uppercase text-sm tracking-wide">Detail Pekerjaan</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Wilayah -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> Wilayah Tugas
                        </label>
                        <input type="text" 
                               name="wilayah" 
                               value="{{ old('wilayah', $technician->wilayah) }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>

                    <!-- Spesialisasi -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-star text-gray-400 mr-1"></i> Spesialisasi
                        </label>
                        <select name="spesialisasi" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                            <option value="PSB" {{ old('spesialisasi', $technician->spesialisasi) == 'PSB' ? 'selected' : '' }}>PSB</option>
                            <option value="Assurance" {{ old('spesialisasi', $technician->spesialisasi) == 'Assurance' ? 'selected' : '' }}>Assurance</option>
                            <option value="Gangguan" {{ old('spesialisasi', $technician->spesialisasi) == 'Gangguan' ? 'selected' : '' }}>Gangguan</option>
                            <option value="Instalasi" {{ old('spesialisasi', $technician->spesialisasi) == 'Instalasi' ? 'selected' : '' }}>Instalasi</option>
                            <option value="Maintenance" {{ old('spesialisasi', $technician->spesialisasi) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>

                    <!-- Mitra -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-handshake text-gray-400 mr-1"></i> Mitra Partner
                        </label>
                        <select name="mitra" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                            <option value="Telkom" {{ old('mitra', $technician->mitra) == 'Telkom' ? 'selected' : '' }}>Telkom</option>
                            <option value="Famika" {{ old('mitra', $technician->mitra) == 'Famika' ? 'selected' : '' }}>Famika</option>
                            <option value="XYZ" {{ old('mitra', $technician->mitra) == 'XYZ' ? 'selected' : '' }}>Mitra XYZ</option>
                        </select>
                    </div>

                    <!-- Plat Nomor -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-motorcycle text-gray-400 mr-1"></i> Plat Nomor
                        </label>
                        <input type="text" 
                               name="plat_nomor" 
                               value="{{ old('plat_nomor', $technician->plat_nomor) }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold uppercase focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                    </div>

                    <!-- No WhatsApp -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fab fa-whatsapp text-gray-400 mr-1"></i> Nomor WhatsApp
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold text-sm">+62</span>
                            <input type="tel" 
                                   name="no_whatsapp" 
                                   value="{{ old('no_whatsapp', $technician->no_whatsapp) }}"
                                   class="w-full pl-14 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                                   placeholder="812-xxxx-xxxx">
                        </div>
                    </div>

                </div>
            </div>

            <!-- STATUS CONTROL -->
            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-200">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-toggle-on text-green-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 uppercase text-sm tracking-wide">Status Ketersediaan</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:bg-gray-50 {{ $technician->status_ketersediaan == 'available' ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                        <input type="radio" 
                               name="status_ketersediaan" 
                               value="available" 
                               {{ $technician->status_ketersediaan == 'available' ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center peer-checked:bg-green-600">
                                <i class="fas fa-circle text-green-600 peer-checked:text-white"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm text-gray-800">Available</p>
                                <p class="text-xs text-gray-500">Siap menerima tugas</p>
                            </div>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:bg-gray-50 {{ $technician->status_ketersediaan == 'busy' ? 'border-orange-500 bg-orange-50' : 'border-gray-200' }}">
                        <input type="radio" 
                               name="status_ketersediaan" 
                               value="busy" 
                               {{ $technician->status_ketersediaan == 'busy' ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center peer-checked:bg-orange-600">
                                <i class="fas fa-circle-notch text-orange-600 peer-checked:text-white"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm text-gray-800">Busy</p>
                                <p class="text-xs text-gray-500">Sedang bertugas</p>
                            </div>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:bg-gray-50 {{ $technician->status_ketersediaan == 'offline' ? 'border-red-500 bg-red-50' : 'border-gray-200' }}">
                        <input type="radio" 
                               name="status_ketersediaan" 
                               value="offline" 
                               {{ $technician->status_ketersediaan == 'offline' ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center peer-checked:bg-red-600">
                                <i class="fas fa-power-off text-red-600 peer-checked:text-white"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm text-gray-800">Offline</p>
                                <p class="text-xs text-gray-500">Tidak aktif</p>
                            </div>
                        </div>
                    </label>

                </div>
            </div>

            <!-- ASSIGNED TICKETS INFO -->
            @if(isset($technician->tickets) && $technician->tickets->count() > 0)
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-ticket-alt text-white"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-blue-900 mb-2">Tiket yang Sedang Ditangani</h4>
                        <div class="space-y-2">
                            @foreach($technician->tickets->take(3) as $ticket)
                            <div class="flex items-center justify-between bg-white rounded-lg p-3">
                                <div>
                                    <p class="text-sm font-bold text-gray-800">{{ $ticket->no_tiket }}</p>
                                    <p class="text-xs text-gray-500">{{ $ticket->nama_pelanggan }}</p>
                                </div>
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-bold">
                                    {{ $ticket->status }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                        @if($technician->tickets->count() > 3)
                        <p class="text-xs text-blue-700 mt-2">+{{ $technician->tickets->count() - 3 }} tiket lainnya</p>
                        @endif>
                    </div>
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
                    <a href="{{ route('technicians.index') }}"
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
                <p class="text-sm text-red-700 mb-4">Penghapusan teknisi bersifat permanen. Semua history tiket yang ditangani akan tetap tersimpan, namun tidak bisa assign tiket baru ke teknisi ini.</p>
                <form action="{{ route('technicians.destroy', $technician->id) }}" 
                      method="POST" 
                      onsubmit="return confirm('⚠️ PERINGATAN!\n\nYakin ingin menghapus teknisi {{ $technician->name }}?\n\nTindakan ini tidak dapat dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-colors inline-flex items-center gap-2">
                        <i class="fas fa-trash"></i>
                        Hapus Teknisi Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection