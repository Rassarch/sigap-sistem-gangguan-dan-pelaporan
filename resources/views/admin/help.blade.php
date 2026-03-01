@extends('layouts.admin')

@section('content')
<div class="space-y-6" x-data="helpCenter()">
    
    <!-- PAGE HEADER -->
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-8 text-white shadow-lg shadow-red-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                    <i class="fas fa-question-circle text-white text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-black">Pusat Bantuan</h1>
                    <p class="text-red-100 text-sm mt-1">Panduan lengkap sistem SIGAP Telkom Metro</p>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="flex items-center gap-4">
                <div class="bg-white/20 backdrop-blur-sm rounded-xl px-4 py-3 text-center">
                    <p class="text-2xl font-black">25+</p>
                    <p class="text-xs text-red-100 font-semibold">FAQ</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-xl px-4 py-3 text-center">
                    <p class="text-2xl font-black">8</p>
                    <p class="text-xs text-red-100 font-semibold">Video</p>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="mt-6">
            <div class="relative">
                <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-red-300"></i>
                <input 
                    type="text" 
                    x-model="searchQuery"
                    @input="filterContent"
                    placeholder="Cari panduan, tutorial, atau FAQ... (contoh: reset password, assign teknisi)"
                    class="w-full pl-14 pr-4 py-4 bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-xl text-white placeholder-red-200 focus:outline-none focus:border-white/40 focus:bg-white/20 transition-all font-medium">
                <div x-show="searchQuery" 
                     @click="searchQuery = ''; filterContent()"
                     class="absolute right-5 top-1/2 -translate-y-1/2 cursor-pointer text-red-200 hover:text-white transition-colors">
                    <i class="fas fa-times"></i>
                </div>
            </div>
            
            <!-- Search Results Count -->
            <div x-show="searchQuery" x-transition class="mt-3 text-sm text-red-100">
                <span x-text="searchResults.length"></span> hasil ditemukan untuk "<span x-text="searchQuery"></span>"
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('tickets.create') }}" 
           class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:border-red-200 transition-all">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-plus text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-sm mb-1">Buat Tiket</h3>
            <p class="text-xs text-gray-500">Input gangguan baru</p>
        </a>

        <a href="{{ route('technicians.index') }}" 
           class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:border-green-200 transition-all">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-users text-green-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-sm mb-1">Teknisi</h3>
            <p class="text-xs text-gray-500">Kelola personil</p>
        </a>

        <button @click="activeTab = 'video'" 
                class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:border-purple-200 transition-all text-left">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-play-circle text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-sm mb-1">Video Tutorial</h3>
            <p class="text-xs text-gray-500">Panduan visual</p>
        </button>

        <button @click="activeTab = 'contact'" 
                class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:border-orange-200 transition-all text-left">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-headset text-orange-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-sm mb-1">Hubungi Kami</h3>
            <p class="text-xs text-gray-500">Support 24/7</p>
        </button>
    </div>

    <!-- CATEGORY TABS -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-2">
        <div class="flex flex-wrap gap-2">
            <button 
                @click="activeTab = 'all'"
                :class="activeTab === 'all' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                <i class="fas fa-th-large"></i>
                <span>Semua</span>
            </button>
            <button 
                @click="activeTab = 'getting-started'"
                :class="activeTab === 'getting-started' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                <i class="fas fa-rocket"></i>
                <span>Getting Started</span>
            </button>
            <button 
                @click="activeTab = 'dispatcher'"
                :class="activeTab === 'dispatcher' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                <i class="fas fa-clipboard-list"></i>
                <span>Untuk Dispatcher</span>
            </button>
            <button 
                @click="activeTab = 'technician'"
                :class="activeTab === 'technician' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                <i class="fas fa-tools"></i>
                <span>Untuk Teknisi</span>
            </button>
            <button 
                @click="activeTab = 'troubleshooting'"
                :class="activeTab === 'troubleshooting' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Troubleshooting</span>
            </button>
            <button 
                @click="activeTab = 'video'"
                :class="activeTab === 'video' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                <i class="fas fa-video"></i>
                <span>Video Tutorial</span>
            </button>
            <button 
                @click="activeTab = 'contact'"
                :class="activeTab === 'contact' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold transition-all">
                <i class="fas fa-phone-alt"></i>
                <span>Kontak</span>
            </button>
        </div>
    </div>

    <!-- CONTENT AREA -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- MAIN CONTENT -->
        <div class="lg:col-span-2 space-y-6">

            <!-- GETTING STARTED -->
            <div x-show="activeTab === 'all' || activeTab === 'getting-started'" 
                 x-transition
                 class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="fas fa-rocket text-white"></i>
                        </div>
                        <h2 class="text-xl font-black text-white">Getting Started</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-xl p-4">
                        <h3 class="font-bold text-blue-900 text-sm mb-2">
                            <i class="fas fa-info-circle mr-2"></i>Selamat Datang di SIGAP
                        </h3>
                        <p class="text-xs text-blue-700 leading-relaxed">
                            Sistem Informasi Gangguan dan Penanganan (SIGAP) adalah platform terintegrasi untuk monitoring dan dispatch gangguan jaringan IndiHome Telkom Metro secara real-time.
                        </p>
                    </div>

                    <!-- Quick Start Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="group bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 hover:shadow-md transition-all cursor-pointer border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <span class="text-blue-600 font-black text-sm">1</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm mb-1">Login ke Sistem</h4>
                                    <p class="text-xs text-gray-600">Gunakan kredensial yang diberikan admin untuk akses pertama kali</p>
                                </div>
                            </div>
                        </div>

                        <div class="group bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 hover:shadow-md transition-all cursor-pointer border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <span class="text-green-600 font-black text-sm">2</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm mb-1">Setup Profil</h4>
                                    <p class="text-xs text-gray-600">Lengkapi informasi profil dan ganti password default</p>
                                </div>
                            </div>
                        </div>

                        <div class="group bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 hover:shadow-md transition-all cursor-pointer border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <span class="text-purple-600 font-black text-sm">3</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm mb-1">Pelajari Dashboard</h4>
                                    <p class="text-xs text-gray-600">Kenali fitur-fitur utama dan navigasi sistem</p>
                                </div>
                            </div>
                        </div>

                        <div class="group bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 hover:shadow-md transition-all cursor-pointer border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <span class="text-orange-600 font-black text-sm">4</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm mb-1">Mulai Dispatch</h4>
                                    <p class="text-xs text-gray-600">Buat tiket pertama dan assign ke teknisi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DISPATCHER GUIDE -->
            <div x-show="activeTab === 'all' || activeTab === 'dispatcher'" 
                 x-transition
                 class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-red-600 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-white"></i>
                        </div>
                        <h2 class="text-xl font-black text-white">Panduan Dispatcher</h2>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    
                    <!-- Telegram Parser -->
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-black">1</div>
                            <h3 class="font-black text-gray-800">Format Chat Telegram</h3>
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-4">Agar Telegram Parser dapat ekstrak data otomatis, gunakan format standar:</p>
                        
                        <div class="bg-gray-900 rounded-xl p-5 font-mono text-xs text-green-400 mb-4 relative overflow-hidden">
                            <div class="absolute top-3 right-3">
                                <button 
                                    @click="copyToClipboard($el.nextElementSibling.textContent)"
                                    class="px-3 py-1 bg-white/10 hover:bg-white/20 rounded-lg text-white text-xs font-bold transition-colors">
                                    <i class="fas fa-copy mr-1"></i> Copy
                                </button>
                            </div>
                            <pre class="leading-relaxed"><code>#TIKET_BARU
NO_TIKET: IN12345678
NAMA: [Nama Pelanggan]
ID_PEL: 1223456789
ODP: ODP-MTR-FCA/01
GANGGUAN: LOSS / PSB / MAINTENANCE
AREA: METRO PUSAT</code></pre>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                                <h4 class="font-bold text-blue-800 text-xs uppercase mb-2">
                                    <i class="fas fa-lightbulb mr-1"></i> Tips Ekstrak
                                </h4>
                                <p class="text-xs text-blue-700">
                                    Copy text dari Telegram → Paste di form "Ekstrak Data" → Klik Parse → Review → Submit
                                </p>
                            </div>
                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                                <h4 class="font-bold text-orange-800 text-xs uppercase mb-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Penting
                                </h4>
                                <p class="text-xs text-orange-700">
                                    Pastikan ID ODP sesuai label fisik untuk akurasi pemetaan lokasi
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Workflow -->
                    <div class="pt-6 border-t border-gray-100">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-xs font-black">2</div>
                            <h3 class="font-black text-gray-800">Alur Kerja Dispatch</h3>
                        </div>

                        <div class="space-y-4">
                            <div class="flex gap-4">
                                <div class="flex-none w-1 rounded-full bg-gray-200"></div>
                                <div class="space-y-5 pb-2">
                                    <div class="relative">
                                        <div class="absolute -left-[21px] w-4 h-4 rounded-full bg-red-600 ring-4 ring-white"></div>
                                        <div class="bg-gray-50 rounded-xl p-4">
                                            <p class="text-sm font-bold text-gray-800 mb-1">
                                                <i class="fas fa-eye text-red-600 mr-2"></i>Monitoring & Input
                                            </p>
                                            <p class="text-xs text-gray-600">
                                                Pantau grup Telegram SIGAP → Extract data menggunakan parser → Input manual jika format tidak standar
                                            </p>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <div class="absolute -left-[21px] w-4 h-4 rounded-full bg-blue-600 ring-4 ring-white"></div>
                                        <div class="bg-gray-50 rounded-xl p-4">
                                            <p class="text-sm font-bold text-gray-800 mb-1">
                                                <i class="fas fa-user-plus text-blue-600 mr-2"></i>Assign Teknisi
                                            </p>
                                            <p class="text-xs text-gray-600">
                                                Pilih teknisi dengan status "Available" → Sesuaikan spesialisasi (PSB/Assurance/Maintenance) → Pertimbangkan lokasi terdekat
                                            </p>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <div class="absolute -left-[21px] w-4 h-4 rounded-full bg-orange-600 ring-4 ring-white"></div>
                                        <div class="bg-gray-50 rounded-xl p-4">
                                            <p class="text-sm font-bold text-gray-800 mb-1">
                                                <i class="fas fa-clock text-orange-600 mr-2"></i>Monitoring Progress
                                            </p>
                                            <p class="text-xs text-gray-600">
                                                Tracking real-time di map → Cek update status teknisi → Koordinasi via WhatsApp jika diperlukan
                                            </p>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <div class="absolute -left-[21px] w-4 h-4 rounded-full bg-green-600 ring-4 ring-white"></div>
                                        <div class="bg-gray-50 rounded-xl p-4">
                                            <p class="text-sm font-bold text-gray-800 mb-1">
                                                <i class="fas fa-check-circle text-green-600 mr-2"></i>Closing Tiket
                                            </p>
                                            <p class="text-xs text-gray-600">
                                                Verifikasi upload BA (Berita Acara) → Pastikan status "Resolved" → Update database pelaporan
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tips & Best Practices -->
                    <div class="pt-6 border-t border-gray-100">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-xs font-black">3</div>
                            <h3 class="font-black text-gray-800">Tips & Best Practices</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-green-600 text-lg"></i>
                                    <div>
                                        <h4 class="font-bold text-green-800 text-xs mb-1">Prioritas Gangguan Massal</h4>
                                        <p class="text-xs text-green-700">Tiket dengan flag "Massal" harus diprioritaskan karena berdampak ke banyak pelanggan</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-200 rounded-xl p-4">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-map-marked-alt text-blue-600 text-lg"></i>
                                    <div>
                                        <h4 class="font-bold text-blue-800 text-xs mb-1">Clustering Lokasi</h4>
                                        <p class="text-xs text-blue-700">Assign teknisi berdasarkan kedekatan lokasi untuk efisiensi waktu tempuh</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-orange-50 to-amber-50 border border-orange-200 rounded-xl p-4">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-clock text-orange-600 text-lg"></i>
                                    <div>
                                        <h4 class="font-bold text-orange-800 text-xs mb-1">Response Time Target</h4>
                                        <p class="text-xs text-orange-700">Target assign < 15 menit dari tiket masuk, resolusi < 4 jam untuk gangguan normal</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-200 rounded-xl p-4">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-comments text-purple-600 text-lg"></i>
                                    <div>
                                        <h4 class="font-bold text-purple-800 text-xs mb-1">Komunikasi Proaktif</h4>
                                        <p class="text-xs text-purple-700">Update pelanggan via WA jika estimasi penyelesaian > 2 jam</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- TECHNICIAN GUIDE -->
            <div x-show="activeTab === 'all' || activeTab === 'technician'" 
                 x-transition
                 class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="fas fa-tools text-white"></i>
                        </div>
                        <h2 class="text-xl font-black text-white">Panduan Teknisi</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="bg-green-50 border-l-4 border-green-500 rounded-xl p-4">
                        <p class="text-xs text-green-700">
                            <i class="fas fa-mobile-alt mr-2"></i>
                            <strong>Mobile-First:</strong> Panduan ini dioptimalkan untuk akses via smartphone teknisi di lapangan
                        </p>
                    </div>

                    <div class="space-y-3">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="font-bold text-gray-800 text-sm mb-2 flex items-center gap-2">
                                <span class="w-6 h-6 bg-green-100 text-green-600 rounded-lg flex items-center justify-center text-xs font-black">1</span>
                                Update Status Ketersediaan
                            </h4>
                            <p class="text-xs text-gray-600 mb-2">Selalu update status Anda agar dispatcher tahu ketersediaan real-time</p>
                            <div class="flex gap-2">
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Available = Siap</span>
                                <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-bold">Busy = Bertugas</span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-bold">Offline = Istirahat</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="font-bold text-gray-800 text-sm mb-2 flex items-center gap-2">
                                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xs font-black">2</span>
                                Terima Tugas Baru
                            </h4>
                            <p class="text-xs text-gray-600">
                                Notifikasi akan masuk via app → Klik "Terima" → Status otomatis berubah "Assigned" → Gunakan tombol "Navigasi" untuk route ke lokasi
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="font-bold text-gray-800 text-sm mb-2 flex items-center gap-2">
                                <span class="w-6 h-6 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center text-xs font-black">3</span>
                                Update Progress
                            </h4>
                            <p class="text-xs text-gray-600">
                                Klik "Mulai" saat tiba lokasi → Status jadi "In Progress" → Upload foto evidence → Isi catatan pekerjaan
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="font-bold text-gray-800 text-sm mb-2 flex items-center gap-2">
                                <span class="w-6 h-6 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center text-xs font-black">4</span>
                                Closing & BA
                            </h4>
                            <p class="text-xs text-gray-600 mb-2">
                                Setelah selesai perbaikan, wajib upload:
                            </p>
                            <ul class="text-xs text-gray-600 space-y-1">
                                <li><i class="fas fa-check text-green-600 mr-2"></i>Foto Before/After</li>
                                <li><i class="fas fa-check text-green-600 mr-2"></i>Berita Acara (BA) hasil pekerjaan</li>
                                <li><i class="fas fa-check text-green-600 mr-2"></i>Tanda tangan pelanggan (jika memungkinkan)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TROUBLESHOOTING -->
            <div x-show="activeTab === 'all' || activeTab === 'troubleshooting'" 
                 x-transition
                 class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-white"></i>
                        </div>
                        <h2 class="text-xl font-black text-white">Troubleshooting</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        
                        <!-- Problem 1 -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-bug text-red-500"></i>
                                    <span class="font-bold text-gray-800 text-sm">Tidak bisa login ke sistem</span>
                                </div>
                                <i class="fas fa-chevron-down transition-transform" :class="open && 'rotate-180'"></i>
                            </button>
                            <div x-show="open" x-transition class="p-4 bg-white border-t border-gray-200">
                                <p class="text-xs text-gray-600 mb-3"><strong>Solusi:</strong></p>
                                <ol class="text-xs text-gray-600 space-y-2 list-decimal list-inside">
                                    <li>Pastikan kredensial (email & password) sudah benar</li>
                                    <li>Clear browser cache & cookies</li>
                                    <li>Coba browser berbeda (Chrome/Firefox recommended)</li>
                                    <li>Hubungi admin untuk reset password jika lupa</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Problem 2 -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-bug text-red-500"></i>
                                    <span class="font-bold text-gray-800 text-sm">Error 500 saat assign teknisi</span>
                                </div>
                                <i class="fas fa-chevron-down transition-transform" :class="open && 'rotate-180'"></i>
                            </button>
                            <div x-show="open" x-transition class="p-4 bg-white border-t border-gray-200">
                                <p class="text-xs text-gray-600 mb-3"><strong>Penyebab umum:</strong></p>
                                <ul class="text-xs text-gray-600 space-y-2 list-disc list-inside mb-3">
                                    <li>Teknisi yang dipilih sedang offline</li>
                                    <li>Database connection timeout</li>
                                    <li>Tiket sudah ter-assign ke teknisi lain</li>
                                </ul>
                                <p class="text-xs text-gray-600"><strong>Solusi:</strong> Refresh halaman dan coba lagi. Jika masih error, hubungi IT support.</p>
                            </div>
                        </div>

                        <!-- Problem 3 -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-bug text-red-500"></i>
                                    <span class="font-bold text-gray-800 text-sm">GPS location tidak akurat</span>
                                </div>
                                <i class="fas fa-chevron-down transition-transform" :class="open && 'rotate-180'"></i>
                            </button>
                            <div x-show="open" x-transition class="p-4 bg-white border-t border-gray-200">
                                <p class="text-xs text-gray-600 mb-3"><strong>Solusi:</strong></p>
                                <ol class="text-xs text-gray-600 space-y-2 list-decimal list-inside">
                                    <li>Pastikan GPS device aktif (untuk teknisi mobile)</li>
                                    <li>Berikan permission "Allow Location" ke browser/app</li>
                                    <li>Pastikan berada di area outdoor dengan sinyal GPS bagus</li>
                                    <li>Restart aplikasi atau device jika diperlukan</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Problem 4 -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-bug text-red-500"></i>
                                    <span class="font-bold text-gray-800 text-sm">Upload BA gagal / file terlalu besar</span>
                                </div>
                                <i class="fas fa-chevron-down transition-transform" :class="open && 'rotate-180'"></i>
                            </button>
                            <div x-show="open" x-transition class="p-4 bg-white border-t border-gray-200">
                                <p class="text-xs text-gray-600 mb-3"><strong>Batasan file:</strong></p>
                                <ul class="text-xs text-gray-600 space-y-2 list-disc list-inside mb-3">
                                    <li>Max ukuran: 5MB per file</li>
                                    <li>Format: PDF, JPG, PNG</li>
                                    <li>Total max: 3 file per tiket</li>
                                </ul>
                                <p class="text-xs text-gray-600"><strong>Solusi:</strong> Kompres file gambar menggunakan tools online atau kurangi resolusi foto sebelum upload.</p>
                            </div>
                        </div>

                        <!-- Problem 5 -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-bug text-red-500"></i>
                                    <span class="font-bold text-gray-800 text-sm">Telegram Parser tidak bisa extract data</span>
                                </div>
                                <i class="fas fa-chevron-down transition-transform" :class="open && 'rotate-180'"></i>
                            </button>
                            <div x-show="open" x-transition class="p-4 bg-white border-t border-gray-200">
                                <p class="text-xs text-gray-600 mb-3"><strong>Checklist:</strong></p>
                                <ol class="text-xs text-gray-600 space-y-2 list-decimal list-inside">
                                    <li>Pastikan format chat mengikuti template standar (lihat section "Format Chat Telegram")</li>
                                    <li>Cek apakah ada typo di field key (NO_TIKET, NAMA, dll)</li>
                                    <li>Hindari karakter special atau emoji di text</li>
                                    <li>Jika tetap gagal, gunakan input manual form</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Problem 6 -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-bug text-red-500"></i>
                                    <span class="font-bold text-gray-800 text-sm">Data tiket tidak tersimpan</span>
                                </div>
                                <i class="fas fa-chevron-down transition-transform" :class="open && 'rotate-180'"></i>
                            </button>
                            <div x-show="open" x-transition class="p-4 bg-white border-t border-gray-200">
                                <p class="text-xs text-gray-600 mb-3"><strong>Kemungkinan penyebab:</strong></p>
                                <ul class="text-xs text-gray-600 space-y-2 list-disc list-inside mb-3">
                                    <li>Koneksi internet terputus saat submit</li>
                                    <li>Session timeout (lebih dari 2 jam idle)</li>
                                    <li>Required field tidak terisi lengkap</li>
                                </ul>
                                <p class="text-xs text-gray-600"><strong>Solusi:</strong> Cek koneksi internet, refresh halaman, dan re-submit form. Pastikan semua field mandatory terisi.</p>
                            </div>
                        </div>

                    </div>

                    <div class="mt-6 bg-red-50 border-l-4 border-red-500 rounded-xl p-4">
                        <p class="text-xs text-red-700">
                            <i class="fas fa-life-ring mr-2"></i>
                            <strong>Masalah tidak terselesaikan?</strong> Hubungi IT Support melalui tab "Kontak" atau via WhatsApp di nomor yang tertera.
                        </p>
                    </div>
                </div>
            </div>

            <!-- VIDEO TUTORIAL -->
            <div x-show="activeTab === 'video'" 
                 x-transition
                 class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="fas fa-video text-white"></i>
                        </div>
                        <h2 class="text-xl font-black text-white">Video Tutorial</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        
                        <!-- Video Card 1 -->
                        <div class="group bg-gray-900 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                            <div class="aspect-video bg-gradient-to-br from-purple-600 to-blue-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/30"></div>
                                <i class="fas fa-play-circle text-white text-5xl relative z-10 group-hover:scale-110 transition-transform"></i>
                                <span class="absolute bottom-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-2 py-1 rounded">8:45</span>
                            </div>
                            <div class="p-4 bg-white">
                                <h4 class="font-bold text-gray-800 text-sm mb-1">Quick Start - Dashboard Overview</h4>
                                <p class="text-xs text-gray-500">Pengenalan interface dan fitur utama sistem SIGAP</p>
                            </div>
                        </div>

                        <!-- Video Card 2 -->
                        <div class="group bg-gray-900 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                            <div class="aspect-video bg-gradient-to-br from-red-600 to-orange-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/30"></div>
                                <i class="fas fa-play-circle text-white text-5xl relative z-10 group-hover:scale-110 transition-transform"></i>
                                <span class="absolute bottom-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-2 py-1 rounded">12:30</span>
                            </div>
                            <div class="p-4 bg-white">
                                <h4 class="font-bold text-gray-800 text-sm mb-1">Cara Input & Assign Tiket</h4>
                                <p class="text-xs text-gray-500">Step-by-step membuat tiket baru dan dispatch ke teknisi</p>
                            </div>
                        </div>

                        <!-- Video Card 3 -->
                        <div class="group bg-gray-900 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                            <div class="aspect-video bg-gradient-to-br from-green-600 to-teal-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/30"></div>
                                <i class="fas fa-play-circle text-white text-5xl relative z-10 group-hover:scale-110 transition-transform"></i>
                                <span class="absolute bottom-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-2 py-1 rounded">6:15</span>
                            </div>
                            <div class="p-4 bg-white">
                                <h4 class="font-bold text-gray-800 text-sm mb-1">Telegram Parser Tutorial</h4>
                                <p class="text-xs text-gray-500">Cara menggunakan fitur ekstraksi data otomatis dari chat</p>
                            </div>
                        </div>

                        <!-- Video Card 4 -->
                        <div class="group bg-gray-900 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                            <div class="aspect-video bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/30"></div>
                                <i class="fas fa-play-circle text-white text-5xl relative z-10 group-hover:scale-110 transition-transform"></i>
                                <span class="absolute bottom-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-2 py-1 rounded">9:20</span>
                            </div>
                            <div class="p-4 bg-white">
                                <h4 class="font-bold text-gray-800 text-sm mb-1">Monitoring Real-Time</h4>
                                <p class="text-xs text-gray-500">Tracking lokasi teknisi dan update progress tiket</p>
                            </div>
                        </div>

                        <!-- Video Card 5 -->
                        <div class="group bg-gray-900 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                            <div class="aspect-video bg-gradient-to-br from-orange-600 to-red-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/30"></div>
                                <i class="fas fa-play-circle text-white text-5xl relative z-10 group-hover:scale-110 transition-transform"></i>
                                <span class="absolute bottom-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-2 py-1 rounded">5:45</span>
                            </div>
                            <div class="p-4 bg-white">
                                <h4 class="font-bold text-gray-800 text-sm mb-1">Upload BA & Closing</h4>
                                <p class="text-xs text-gray-500">Prosedur closing tiket dan dokumentasi hasil kerja</p>
                            </div>
                        </div>

                        <!-- Video Card 6 -->
                        <div class="group bg-gray-900 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                            <div class="aspect-video bg-gradient-to-br from-pink-600 to-purple-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/30"></div>
                                <i class="fas fa-play-circle text-white text-5xl relative z-10 group-hover:scale-110 transition-transform"></i>
                                <span class="absolute bottom-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-2 py-1 rounded">7:30</span>
                            </div>
                            <div class="p-4 bg-white">
                                <h4 class="font-bold text-gray-800 text-sm mb-1">Generate Reports</h4>
                                <p class="text-xs text-gray-500">Cara membuat dan export laporan harian/bulanan</p>
                            </div>
                        </div>

                    </div>

                    <div class="mt-6 bg-purple-50 border-l-4 border-purple-500 rounded-xl p-4">
                        <p class="text-xs text-purple-700">
                            <i class="fas fa-youtube text-red-600 mr-2"></i>
                            <strong>Playlist lengkap tersedia di YouTube Channel:</strong> 
                            <a href="#" class="underline font-bold hover:text-purple-900">Telkom Metro Training</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- CONTACT / SUPPORT -->
            <div x-show="activeTab === 'contact'" 
                 x-transition
                 class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500 to-red-600 p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="fas fa-headset text-white"></i>
                        </div>
                        <h2 class="text-xl font-black text-white">Hubungi Kami</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    
                    <!-- IT Support -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-laptop-code text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-blue-900 mb-2">IT Support (Sistem SIGAP)</h3>
                                <div class="space-y-2 text-sm">
                                    <p class="text-blue-800">
                                        <i class="fas fa-phone-alt text-blue-600 mr-2"></i>
                                        <strong>Phone:</strong> <a href="tel:+6281234567890" class="font-bold hover:underline">0812-3456-7890</a>
                                    </p>
                                    <p class="text-blue-800">
                                        <i class="fab fa-whatsapp text-green-600 mr-2"></i>
                                        <strong>WhatsApp:</strong> <a href="https://wa.me/6281234567890" target="_blank" class="font-bold hover:underline">0812-3456-7890</a>
                                    </p>
                                    <p class="text-blue-800">
                                        <i class="fas fa-envelope text-blue-600 mr-2"></i>
                                        <strong>Email:</strong> <a href="mailto:support.sigap@telkom.co.id" class="font-bold hover:underline">support.sigap@telkom.co.id</a>
                                    </p>
                                    <p class="text-blue-700 text-xs mt-3">
                                        <i class="fas fa-clock mr-1"></i> Jam operasional: 24/7 (On-call untuk emergency)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Warehouse / Inventory -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-warehouse text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-green-900 mb-2">WH SO INV (Warehouse)</h3>
                                <div class="space-y-2 text-sm">
                                    <p class="text-green-800">
                                        <i class="fas fa-phone-alt text-green-600 mr-2"></i>
                                        <strong>Ext Inventory:</strong> <span class="font-bold">102</span>
                                    </p>
                                    <p class="text-green-800">
                                        <i class="fas fa-phone-alt text-green-600 mr-2"></i>
                                        <strong>Ext Assurance:</strong> <span class="font-bold">105</span>
                                    </p>
                                    <p class="text-green-700 text-xs mt-3">
                                        <i class="fas fa-info-circle mr-1"></i> Untuk permintaan material & peralatan teknis
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Manager / Koordinator -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user-tie text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-purple-900 mb-2">Koordinator Lapangan</h3>
                                <div class="space-y-2 text-sm">
                                    <p class="text-purple-800">
                                        <i class="fas fa-phone-alt text-purple-600 mr-2"></i>
                                        <strong>Phone:</strong> <a href="tel:+6281987654321" class="font-bold hover:underline">0819-8765-4321</a>
                                    </p>
                                    <p class="text-purple-800">
                                        <i class="fab fa-whatsapp text-green-600 mr-2"></i>
                                        <strong>WhatsApp:</strong> <a href="https://wa.me/6281987654321" target="_blank" class="font-bold hover:underline">0819-8765-4321</a>
                                    </p>
                                    <p class="text-purple-700 text-xs mt-3">
                                        <i class="fas fa-clock mr-1"></i> Senin - Jumat: 08:00 - 17:00 WIB
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="bg-gradient-to-br from-red-50 to-red-100 border-2 border-red-300 rounded-2xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-red-600 rounded-xl flex items-center justify-center flex-shrink-0 animate-pulse">
                                <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-red-900 mb-2">Emergency Contact (Gangguan Massal)</h3>
                                <div class="space-y-2 text-sm">
                                    <p class="text-red-800">
                                        <i class="fas fa-phone-volume text-red-600 mr-2"></i>
                                        <strong>Hotline 24/7:</strong> <a href="tel:147" class="font-black text-xl hover:underline">147</a>
                                    </p>
                                    <p class="text-red-700 text-xs mt-3">
                                        <i class="fas fa-info-circle mr-1"></i> Untuk gangguan massive yang berdampak > 50 pelanggan
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="pt-6 border-t border-gray-200">
                        <h3 class="font-bold text-gray-800 mb-4">Kirim Pesan</h3>
                        <form class="space-y-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-2">Nama</label>
                                <input type="text" 
                                       placeholder="Nama Anda"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-2">Email</label>
                                <input type="email" 
                                       placeholder="email@example.com"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-2">Kategori</label>
                                <select class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                    <option>Technical Support</option>
                                    <option>Feature Request</option>
                                    <option>Bug Report</option>
                                    <option>General Inquiry</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-2">Pesan</label>
                                <textarea 
                                    rows="4"
                                    placeholder="Jelaskan permasalahan atau pertanyaan Anda..."
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none"></textarea>
                            </div>
                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold shadow-lg shadow-red-200 transition-all">
                                <i class="fas fa-paper-plane"></i>
                                <span>Kirim Pesan</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>

        <!-- SIDEBAR -->
        <div class="space-y-6">
            
            <!-- Status Legend -->
            <div class="bg-gray-900 rounded-2xl p-6 text-white shadow-lg">
                <h3 class="text-sm font-bold uppercase tracking-widest mb-4 text-gray-400">
                    <i class="fas fa-circle-info mr-2"></i>Legend Status
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3 hover:bg-white/10 transition-colors">
                        <span class="w-3 h-3 rounded-full bg-orange-500 animate-pulse flex-shrink-0"></span>
                        <div class="text-xs">
                            <p class="font-bold">WAITING</p>
                            <p class="text-gray-400 text-[10px]">Tiket baru, belum assigned</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3 hover:bg-white/10 transition-colors">
                        <span class="w-3 h-3 rounded-full bg-blue-500 flex-shrink-0"></span>
                        <div class="text-xs">
                            <p class="font-bold">ASSIGNED</p>
                            <p class="text-gray-400 text-[10px]">Teknisi menuju lokasi</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3 hover:bg-white/10 transition-colors">
                        <span class="w-3 h-3 rounded-full bg-purple-500 flex-shrink-0"></span>
                        <div class="text-xs">
                            <p class="font-bold">IN PROGRESS</p>
                            <p class="text-gray-400 text-[10px]">Sedang dikerjakan</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3 hover:bg-white/10 transition-colors">
                        <span class="w-3 h-3 rounded-full bg-green-500 flex-shrink-0"></span>
                        <div class="text-xs">
                            <p class="font-bold">RESOLVED</p>
                            <p class="text-gray-400 text-[10px]">Selesai ditangani</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold uppercase tracking-widest mb-4 text-gray-800">
                    <i class="fas fa-link mr-2"></i>Quick Links
                </h3>
                <div class="space-y-2">
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-red-50 hover:text-red-600 rounded-xl text-sm font-medium transition-colors group">
                        <i class="fas fa-home text-gray-400 group-hover:text-red-600"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('tickets.index') }}" 
                       class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-red-50 hover:text-red-600 rounded-xl text-sm font-medium transition-colors group">
                        <i class="fas fa-ticket-alt text-gray-400 group-hover:text-red-600"></i>
                        <span>Daftar Tiket</span>
                    </a>
                    <a href="{{ route('technicians.index') }}" 
                       class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-red-50 hover:text-red-600 rounded-xl text-sm font-medium transition-colors group">
                        <i class="fas fa-users text-gray-400 group-hover:text-red-600"></i>
                        <span>Teknisi</span>
                    </a>
                    <a href="#" 
                       class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-red-50 hover:text-red-600 rounded-xl text-sm font-medium transition-colors group">
                        <i class="fas fa-file-alt text-gray-400 group-hover:text-red-600"></i>
                        <span>Reports</span>
                    </a>
                </div>
            </div>

            <!-- Download Resources -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-2xl p-6">
                <h3 class="text-sm font-bold uppercase tracking-widest mb-4 text-blue-900">
                    <i class="fas fa-download mr-2"></i>Download
                </h3>
                <div class="space-y-3">
                    <a href="#" 
                       class="flex items-center justify-between p-3 bg-white rounded-xl text-sm hover:shadow-md transition-all group">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500"></i>
                            <div>
                                <p class="font-bold text-gray-800 text-xs">User Manual.pdf</p>
                                <p class="text-[10px] text-gray-500">2.3 MB</p>
                            </div>
                        </div>
                        <i class="fas fa-arrow-down text-gray-400 group-hover:text-blue-600"></i>
                    </a>
                    <a href="#" 
                       class="flex items-center justify-between p-3 bg-white rounded-xl text-sm hover:shadow-md transition-all group">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-excel text-green-500"></i>
                            <div>
                                <p class="font-bold text-gray-800 text-xs">Template BA.xlsx</p>
                                <p class="text-[10px] text-gray-500">45 KB</p>
                            </div>
                        </div>
                        <i class="fas fa-arrow-down text-gray-400 group-hover:text-blue-600"></i>
                    </a>
                    <a href="#" 
                       class="flex items-center justify-between p-3 bg-white rounded-xl text-sm hover:shadow-md transition-all group">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-powerpoint text-orange-500"></i>
                            <div>
                                <p class="font-bold text-gray-800 text-xs">Training Slides.pptx</p>
                                <p class="text-[10px] text-gray-500">8.7 MB</p>
                            </div>
                        </div>
                        <i class="fas fa-arrow-down text-gray-400 group-hover:text-blue-600"></i>
                    </a>
                </div>
            </div>

            <!-- System Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold uppercase tracking-widest mb-4 text-gray-800">
                    <i class="fas fa-info-circle mr-2"></i>System Info
                </h3>
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600">Version</span>
                        <span class="font-bold text-gray-800">v2.5.1</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600">Last Update</span>
                        <span class="font-bold text-gray-800">27 Jan 2026</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-gray-600">Status</span>
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="font-bold text-green-600">Online</span>
                        </span>
                    </div>
                </div>

                <a href="#" class="mt-4 flex items-center justify-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition-colors">
                    <i class="fas fa-history"></i>
                    <span>Lihat Changelog</span>
                </a>
            </div>

            <!-- Feedback Widget -->
            <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="text-center">
                    <i class="fas fa-star text-yellow-300 text-3xl mb-3"></i>
                    <h3 class="font-black text-lg mb-2">Apakah Ini Membantu?</h3>
                    <p class="text-sm text-purple-100 mb-4">Bantu kami meningkatkan pusat bantuan</p>
                    <div class="flex gap-2 justify-center">
                        <button class="flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-sm font-bold transition-all">
                            <i class="fas fa-thumbs-up"></i>
                            <span>Ya</span>
                        </button>
                        <button class="flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-sm font-bold transition-all">
                            <i class="fas fa-thumbs-down"></i>
                            <span>Tidak</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
function helpCenter() {
    return {
        activeTab: 'all',
        searchQuery: '',
        searchResults: [],
        
        init() {
            // Initialize
        },
        
        filterContent() {
            // Simple search functionality
            if (this.searchQuery.trim() === '') {
                this.searchResults = [];
                return;
            }
            
            // This is a placeholder - in production, you'd search through actual content
            const query = this.searchQuery.toLowerCase();
            const mockResults = [
                'Cara reset password',
                'Assign teknisi',
                'Upload BA',
                'Telegram parser error',
                'GPS tidak akurat'
            ].filter(item => item.toLowerCase().includes(query));
            
            this.searchResults = mockResults;
        },
        
        copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                // Show notification or toast
                alert('Format berhasil dicopy!');
            });
        }
    }
}
</script>
@endpush
@endsection