@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="space-y-6" x-data="settingsPage()">
    
    <!-- PAGE HEADER -->
    <div>
        <h1 class="text-2xl font-black text-gray-800">Pengaturan Sistem</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola konfigurasi dan preferensi sistem SIGAP</p>
    </div>

    <!-- TAB NAVIGATION -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-2">
        <div class="flex gap-2 overflow-x-auto scrollbar-hide">
            <button @click="activeTab = 'general'" 
                    :class="activeTab === 'general' ? 'bg-red-600 text-white shadow-lg' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-3 rounded-xl text-sm font-bold transition-all whitespace-nowrap flex items-center gap-2">
                <i class="fas fa-cog"></i>
                <span>Umum</span>
            </button>
            
            <button @click="activeTab = 'notifications'" 
                    :class="activeTab === 'notifications' ? 'bg-red-600 text-white shadow-lg' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-3 rounded-xl text-sm font-bold transition-all whitespace-nowrap flex items-center gap-2">
                <i class="fas fa-bell"></i>
                <span>Notifikasi</span>
            </button>
            
            <button @click="activeTab = 'maps'" 
                    :class="activeTab === 'maps' ? 'bg-red-600 text-white shadow-lg' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-3 rounded-xl text-sm font-bold transition-all whitespace-nowrap flex items-center gap-2">
                <i class="fas fa-map-marker-alt"></i>
                <span>Peta & Lokasi</span>
            </button>
            
            <button @click="activeTab = 'tickets'" 
                    :class="activeTab === 'tickets' ? 'bg-red-600 text-white shadow-lg' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-3 rounded-xl text-sm font-bold transition-all whitespace-nowrap flex items-center gap-2">
                <i class="fas fa-ticket-alt"></i>
                <span>Tiket</span>
            </button>
            
            <button @click="activeTab = 'appearance'" 
                    :class="activeTab === 'appearance' ? 'bg-red-600 text-white shadow-lg' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-3 rounded-xl text-sm font-bold transition-all whitespace-nowrap flex items-center gap-2">
                <i class="fas fa-palette"></i>
                <span>Tampilan</span>
            </button>
            
            <button @click="activeTab = 'advanced'" 
                    :class="activeTab === 'advanced' ? 'bg-red-600 text-white shadow-lg' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-3 rounded-xl text-sm font-bold transition-all whitespace-nowrap flex items-center gap-2">
                <i class="fas fa-tools"></i>
                <span>Lanjutan</span>
            </button>
        </div>
    </div>

    <!-- TAB CONTENT -->
    <div>
        
        <!-- GENERAL TAB -->
        <div x-show="activeTab === 'general'" x-transition class="space-y-6">
            
            <!-- Company Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-building text-red-600"></i>
                    Informasi Perusahaan
                </h3>
                
                <form action="#" method="POST" enctype="multipart/form-data" class="space-y-6" @submit.prevent="saveSettings('general')">
                    @csrf
                    <input type="hidden" name="section" value="general">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Perusahaan</label>
                            <input type="text" name="company_name" value="SIGAP Telkom Metro" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Wilayah</label>
                            <input type="text" name="company_region" value="Metro Lampung" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat</label>
                            <textarea name="company_address" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500">Jl. Telkom No. 1, Metro, Lampung</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Telepon</label>
                            <input type="tel" name="company_phone" value="147" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                            <input type="email" name="company_email" value="support@telkom.co.id" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Logo Perusahaan</label>
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-satellite-dish text-red-600 text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <input type="file" name="company_logo" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                                <p class="text-xs text-gray-500 mt-1">Format: PNG, JPG, SVG. Maksimal 2MB.</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-colors">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Working Hours -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-clock text-blue-600"></i>
                    Jam Operasional
                </h3>
                
                <form action="#" method="POST" class="space-y-4" @submit.prevent="saveSettings('working_hours')">
                    @csrf
                    <input type="hidden" name="section" value="working_hours">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Jam Mulai</label>
                            <input type="time" name="work_start" value="08:00" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Jam Selesai</label>
                            <input type="time" name="work_end" value="17:00" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- NOTIFICATIONS TAB -->
        <div x-show="activeTab === 'notifications'" x-transition class="space-y-6">
            
            <!-- WhatsApp Settings -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fab fa-whatsapp text-green-600"></i>
                    WhatsApp Notifications
                </h3>
                
                <form action="#" method="POST" class="space-y-6" @submit.prevent="saveSettings('whatsapp')">
                    @csrf
                    <input type="hidden" name="section" value="whatsapp">
                    
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">API Provider</label>
                            <select name="wa_provider" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500">
                                <option value="fonnte">Fonnte</option>
                                <option value="wablas">Wablas</option>
                                <option value="twillio">Twillio</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">API Token</label>
                            <input type="text" name="wa_token" value="••••••••••••" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Sender Number</label>
                            <input type="tel" name="wa_sender" value="+62812XXXX" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500">
                        </div>

                        <!-- Notification Toggles -->
                        <div class="pt-4 border-t">
                            <p class="font-bold text-sm text-gray-700 mb-4">Kirim Notifikasi Untuk:</p>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="notify_ticket_created" checked class="w-5 h-5 text-green-600 rounded focus:ring-green-500">
                                    <span class="text-sm font-medium text-gray-700">Tiket baru dibuat</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="notify_technician_assigned" checked class="w-5 h-5 text-green-600 rounded focus:ring-green-500">
                                    <span class="text-sm font-medium text-gray-700">Teknisi ditugaskan</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="notify_ticket_resolved" checked class="w-5 h-5 text-green-600 rounded focus:ring-green-500">
                                    <span class="text-sm font-medium text-gray-700">Tiket diselesaikan</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t">
                        <button type="button" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold transition-colors">
                            <i class="fas fa-vial mr-2"></i> Test Kirim
                        </button>
                        <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold transition-colors">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- MAPS TAB -->
        <div x-show="activeTab === 'maps'" x-transition class="space-y-6">
            
            <!-- Map Configuration -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-map text-blue-600"></i>
                    Konfigurasi Peta
                </h3>
                
                <form action="#" method="POST" class="space-y-6" @submit.prevent="saveSettings('maps')">
                    @csrf
                    <input type="hidden" name="section" value="maps">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Default Latitude</label>
                            <input type="text" name="default_lat" value="-5.1158" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Default Longitude</label>
                            <input type="text" name="default_lng" value="105.3069" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Default Zoom Level</label>
                            <input type="number" name="default_zoom" value="13" min="1" max="20" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kecepatan Rata-rata (km/jam)</label>
                            <input type="number" name="avg_speed" value="30" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Untuk kalkulasi ETA</p>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- TICKETS TAB -->
        <div x-show="activeTab === 'tickets'" x-transition class="space-y-6">
            
            <!-- Ticket Settings -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-ticket-alt text-orange-600"></i>
                    Pengaturan Tiket
                </h3>
                
                <form action="#" method="POST" class="space-y-6" @submit.prevent="saveSettings('tickets')">
                    @csrf
                    <input type="hidden" name="section" value="tickets">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Auto-Assignment</label>
                            <select name="auto_assign" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500">
                                <option value="manual">Manual - Admin assigns</option>
                                <option value="nearest">Auto - Teknisi terdekat</option>
                                <option value="workload">Auto - Berdasarkan workload</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">SLA Response Time (menit)</label>
                            <input type="number" name="sla_response" value="60" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">SLA Resolution Time (jam)</label>
                            <input type="number" name="sla_resolution" value="24" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div class="pt-4 border-t">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="enable_rating" checked class="w-5 h-5 text-orange-600 rounded focus:ring-orange-500">
                                <span class="text-sm font-medium text-gray-700">Aktifkan rating customer setelah selesai</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-xl font-bold transition-colors">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- APPEARANCE TAB -->
        <div x-show="activeTab === 'appearance'" x-transition class="space-y-6">
            
            <!-- Dark Mode -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-moon text-purple-600"></i>
                    Tema Tampilan
                </h3>
                
                <div class="space-y-6">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <div>
                            <p class="font-bold text-gray-800">Dark Mode</p>
                            <p class="text-sm text-gray-600">Aktifkan tema gelap untuk mengurangi kelelahan mata</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="darkMode" class="sr-only peer">
                            <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-purple-600"></div>
                        </label>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                            <div class="text-sm text-blue-800">
                                <p class="font-bold mb-1">Note:</p>
                                <p>Preferensi dark mode disimpan di browser Anda dan berlaku untuk semua halaman admin.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- ADVANCED TAB -->
        <div x-show="activeTab === 'advanced'" x-transition class="space-y-6">
            
            <!-- Database Backup -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-database text-green-600"></i>
                    Database Backup
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <div>
                            <p class="font-bold text-gray-800">Backup Otomatis</p>
                            <p class="text-sm text-gray-600">Backup database setiap hari pukul 02:00 WIB</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                        </label>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" class="flex-1 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold transition-colors">
                            <i class="fas fa-download mr-2"></i> Backup Sekarang
                        </button>
                        <button type="button" class="flex-1 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold transition-colors">
                            <i class="fas fa-upload mr-2"></i> Restore Backup
                        </button>
                    </div>
                </div>
            </div>

            <!-- Cache Management -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-bolt text-yellow-600"></i>
                    Cache Management
                </h3>
                
                <div class="space-y-3">
                    <button type="button" class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors">
                        <div class="text-left">
                            <p class="font-bold text-gray-800">Clear Application Cache</p>
                            <p class="text-sm text-gray-600">Hapus cache aplikasi Laravel</p>
                        </div>
                        <i class="fas fa-trash text-gray-400"></i>
                    </button>

                    <button type="button" class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors">
                        <div class="text-left">
                            <p class="font-bold text-gray-800">Clear Route Cache</p>
                            <p class="text-sm text-gray-600">Hapus cache routing</p>
                        </div>
                        <i class="fas fa-trash text-gray-400"></i>
                    </button>

                    <button type="button" class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors">
                        <div class="text-left">
                            <p class="font-bold text-gray-800">Clear View Cache</p>
                            <p class="text-sm text-gray-600">Hapus compiled views</p>
                        </div>
                        <i class="fas fa-trash text-gray-400"></i>
                    </button>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-6">
                <h3 class="text-lg font-bold text-red-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    Danger Zone
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-bold text-red-900">Reset Semua Pengaturan</p>
                            <p class="text-sm text-red-700">Kembalikan ke konfigurasi default</p>
                        </div>
                        <button type="button" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-colors">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
function settingsPage() {
    return {
        activeTab: 'general',
        darkMode: localStorage.getItem('theme') === 'dark',
        saving: false,
        
        init() {
            // Watch for dark mode changes
            this.$watch('darkMode', value => {
                localStorage.setItem('theme', value ? 'dark' : 'light');
                if (value) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });
        },
        
        saveSettings(section) {
            this.saving = true;
            
            // Get form data
            const form = event.target;
            const formData = new FormData(form);
            
            // Send to server
            fetch('/admin/settings/update', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                this.saving = false;
                this.showNotification('Pengaturan berhasil disimpan!', 'success');
            })
            .catch(error => {
                this.saving = false;
                this.showNotification('Terjadi kesalahan saat menyimpan', 'error');
                console.error('Error:', error);
            });
        },
        
        clearCache(type) {
            if (!confirm('Yakin ingin menghapus cache ' + type + '?')) return;
            
            fetch('/admin/settings/clear-cache', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ type: type })
            })
            .then(response => response.json())
            .then(data => {
                this.showNotification('Cache berhasil dihapus!', 'success');
            })
            .catch(error => {
                this.showNotification('Gagal menghapus cache', 'error');
            });
        },
        
        backupDatabase() {
            if (!confirm('Yakin ingin membuat backup database?')) return;
            
            fetch('/admin/settings/backup', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(response => response.json())
            .then(data => {
                this.showNotification('Backup berhasil dibuat!', 'success');
            })
            .catch(error => {
                this.showNotification('Gagal membuat backup', 'error');
            });
        },
        
        showNotification(message, type) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-20 right-4 z-50 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 animate-slide-in ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } text-white`;
            
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} text-xl"></i>
                <span class="font-bold">${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    }
}
</script>

<style>
@keyframes slide-in {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.animate-slide-in {
    animation: slide-in 0.3s ease-out;
    transition: all 0.3s ease-out;
}
</style>
@endpush

@endsection