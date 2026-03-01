@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- BREADCRUMB -->
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('technicians.index') }}" class="text-gray-500 hover:text-red-600 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Daftar Teknisi
        </a>
        <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
        <span class="text-gray-800 font-semibold">Tambah Teknisi Baru</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- LEFT: FORM -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <!-- Header -->
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-red-50 to-white">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-200">
                            <i class="fas fa-user-plus text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black text-gray-800">Tambah Teknisi Baru</h1>
                            <p class="text-sm text-gray-500 mt-1">Lengkapi data personil lapangan</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('technicians.store') }}" method="POST" class="p-6 space-y-8" x-data="{ 
                    name: '', 
                    email: '', 
                    wilayah: 'Metro',
                    spesialisasi: 'Assurance',
                    mitra: 'Telkom'
                }">
                    @csrf
                    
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
                                       x-model="name"
                                       required
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                       placeholder="Contoh: Budi Santoso">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-envelope text-gray-400 mr-1"></i> Email
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       x-model="email"
                                       required
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                       placeholder="teknisi@telkom.co.id">
                            </div>

                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-lock text-gray-400 mr-1"></i> Password
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       name="password" 
                                       required
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                       placeholder="Minimal 8 karakter">
                                <button type="button" 
                                        onclick="this.previousElementSibling.type = this.previousElementSibling.type === 'password' ? 'text' : 'password'; this.querySelector('i').classList.toggle('fa-eye'); this.querySelector('i').classList.toggle('fa-eye-slash');"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 italic">
                                <i class="fas fa-info-circle"></i> Gunakan kombinasi huruf, angka, dan simbol
                            </p>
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
                                    <span class="text-red-500">*</span>
                                </label>
                                <select name="wilayah" 
                                        x-model="wilayah"
                                        required
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                                    <option value="Metro">Metro</option>
                                    <option value="Gaya Baru">Gaya Baru</option>
                                    <option value="Pringsewu">Pringsewu</option>
                                    <option value="Bandar Lampung">Bandar Lampung</option>
                                </select>
                            </div>

                            <!-- Spesialisasi -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-star text-gray-400 mr-1"></i> Spesialisasi
                                    <span class="text-red-500">*</span>
                                </label>
                                <select name="spesialisasi" 
                                        x-model="spesialisasi"
                                        required
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                                    <option value="Assurance">Assurance (Gangguan)</option>
                                    <option value="PSB">PSB (Pasang Baru)</option>
                                    <option value="Maintenance">Maintenance</option>
                                </select>
                            </div>

                            <!-- Mitra -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-handshake text-gray-400 mr-1"></i> Mitra Partner
                                    <span class="text-red-500">*</span>
                                </label>
                                <select name="mitra" 
                                        x-model="mitra"
                                        required
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                                    <option value="Telkom">Telkom</option>
                                    <option value="Famika">Famika</option>
                                </select>
                            </div>

                            <!-- Plat Nomor -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-motorcycle text-gray-400 mr-1"></i> Plat Nomor
                                </label>
                                <input type="text" 
                                       name="plat_nomor" 
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold uppercase focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                       placeholder="BE 1234 XYZ">
                            </div>

                        </div>

                        <!-- No WhatsApp -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fab fa-whatsapp text-gray-400 mr-1"></i> Nomor WhatsApp
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold text-sm">+62</span>
                                <input type="tel" 
                                       name="no_whatsapp" 
                                       class="w-full pl-14 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                       placeholder="812-3456-7890">
                            </div>
                            <p class="text-xs text-gray-500 mt-1 italic">
                                <i class="fas fa-lightbulb"></i> Format: 812-xxxx-xxxx (tanpa +62)
                            </p>
                        </div>

                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="pt-6 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <button type="submit"
                                    class="flex-1 flex items-center justify-center gap-3 bg-red-600 hover:bg-red-700 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-red-200 transition-all group">
                                <i class="fas fa-save text-xl"></i>
                                <span>Simpan Teknisi</span>
                            </button>
                            <a href="{{ route('technicians.index') }}"
                               class="sm:w-auto px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold text-center transition-colors">
                                Batal
                            </a>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <!-- RIGHT: PREVIEW CARD -->
        <div class="lg:col-span-1">
            <div class="sticky top-24 space-y-6">
                
                <!-- Preview Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-4 flex items-center gap-2">
                        <i class="fas fa-eye text-gray-400"></i>
                        Preview Kartu
                    </h3>
                    
                    <div class="bg-gradient-to-br from-red-50 to-white rounded-xl p-5 border border-red-100">
                        <div class="flex items-start gap-4 mb-4">
                            <img src="https://ui-avatars.com/api/?name=Teknisi&background=ef4444&color=fff&size=64&bold=true"
                                 class="w-16 h-16 rounded-xl shadow-lg ring-4 ring-white"
                                 x-bind:src="`https://ui-avatars.com/api/?name=${encodeURIComponent(name || 'Teknisi')}&background=ef4444&color=fff&size=64&bold=true`">
                            
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800" x-text="name || 'Nama Teknisi'"></h4>
                                <p class="text-xs text-gray-500 font-mono" x-text="email || 'email@example.com'"></p>
                                
                                <div class="mt-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        <i class="fas fa-circle"></i>
                                        Available
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3 pt-4 border-t border-gray-200">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500 font-semibold">Spesialisasi:</span>
                                <span class="font-bold text-gray-800" x-text="spesialisasi"></span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500 font-semibold">Mitra:</span>
                                <span class="font-bold text-gray-800" x-text="mitra"></span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500 font-semibold">Wilayah:</span>
                                <span class="font-bold text-gray-800" x-text="wilayah"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-info-circle text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-blue-900 mb-2">Informasi Penting</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Password akan dikirim via email</li>
                                <li>• Teknisi otomatis dalam status "Available"</li>
                                <li>• Data dapat diubah sewaktu-waktu</li>
                                <li>• WhatsApp digunakan untuk notifikasi</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection