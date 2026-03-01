@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- BREADCRUMB -->
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('tickets.index') }}" class="text-gray-500 hover:text-red-600 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Semua Tiket
        </a>
        <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
        <span class="text-gray-800 font-semibold">Dispatch Tiket Baru</span>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-red-50 to-white">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-200">
                    <i class="fas fa-plus text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-gray-800">Dispatch Tiket Baru</h1>
                    <p class="text-sm text-gray-500 mt-1">Laporan gangguan dan penugasan teknisi</p>
                </div>
            </div>
        </div>

        <form action="{{ route('tickets.store') }}" method="POST" class="p-6 space-y-8">
            @csrf
            
            <!-- SMART PARSER SECTION -->
            <div class="bg-gradient-to-br from-slate-50 to-gray-50 rounded-2xl p-6 border-2 border-dashed border-slate-300">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-robot text-white"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800 text-sm uppercase tracking-wide mb-1">Smart Parser AI</h3>
                        <p class="text-xs text-slate-500">Paste chat Telegram untuk ekstraksi otomatis</p>
                    </div>
                    <button type="button" 
                            onclick="parseTelegram()"
                            class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold shadow-lg transition-all">
                        <i class="fas fa-magic mr-1"></i> Ekstrak Data
                    </button>
                </div>
                
                <textarea id="telegram_chat" 
                          rows="4"
                          class="w-full rounded-xl border-slate-200 text-sm focus:ring-2 focus:ring-slate-500 focus:border-transparent font-mono"
                          placeholder="Contoh:
LAPOR GANGGUAN
ID Pelanggan: 123456789
Nama: Budi Santoso
ODP: ODP-MTR-FAA/01
Keluhan: Internet mati total"></textarea>
            </div>

            <!-- DATA PELANGGAN & DISPATCH SECTIONS -->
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
                               id="id_pelanggan"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                               placeholder="Masukkan ID pelanggan">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-user-circle text-gray-400 mr-1"></i> Nama Pelanggan
                        </label>
                        <input type="text" 
                               name="nama_pelanggan" 
                               id="nama_pelanggan"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> ID ODP (Lokasi)
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   name="id_odp" 
                                   id="odp"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold uppercase focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                   placeholder="ODP-MTR-XXX/XX">
                            <span id="geo_status" 
                                  class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-green-600 hidden">
                                <i class="fas fa-check-circle"></i> Koordinat Ditemukan
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-exclamation-triangle text-gray-400 mr-1"></i> Jenis Gangguan
                        </label>
                        <input type="text" 
                               name="jenis_gangguan" 
                               id="jenis_gangguan"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                               placeholder="Contoh: Internet mati total">
                    </div>
                </div>

                <!-- RIGHT: Dispatch Area -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-3 border-b border-gray-200">
                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-red-600"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 uppercase text-sm tracking-wide">Penugasan Teknisi</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-user-shield text-gray-400 mr-1"></i> Pilih Teknisi
                        </label>
                        <select name="teknisi_id" 
                                id="teknisi_id" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                            <option value="">-- Pilih Teknisi Tersedia --</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}"
                                        data-wilayah="{{ strtolower($tech->wilayah) }}"
                                        data-lat="{{ $tech->lat_now }}"
                                        data-lng="{{ $tech->lng_now }}">
                                    {{ $tech->name }} • {{ $tech->wilayah }} • {{ $tech->spesialisasi ?? 'Generalist' }}
                                </option>
                            @endforeach
                        </select>
                        <p id="area_alert"
                           class="text-xs text-orange-600 mt-2 font-bold italic hidden flex items-center gap-1">
                           <i class="fas fa-info-circle"></i> Filter teknisi berdasarkan area ODP
                        </p>
                    </div>

                    <!-- Hidden Coordinates -->
                    <input type="hidden" name="lat_odp" id="lat_odp">
                    <input type="hidden" name="lng_odp" id="lng_odp">

                    <!-- Map Preview -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">
                            <i class="fas fa-map text-gray-400 mr-1"></i> Preview Lokasi ODP
                        </label>
                        <div id="map-preview" 
                             class="h-64 w-full rounded-2xl border-2 border-gray-200 shadow-inner overflow-hidden">
                        </div>
                        <p class="text-xs text-gray-500 mt-2 italic flex items-center gap-1">
                            <i class="fas fa-lightbulb"></i> Peta akan update otomatis saat ODP dikenali
                        </p>
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit"
                            class="flex-1 flex items-center justify-center gap-3 bg-red-600 hover:bg-red-700 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-red-200 transition-all group">
                        <i class="fas fa-paper-plane text-xl group-hover:translate-x-1 transition-transform"></i>
                        <span>Dispatch Teknisi Sekarang</span>
                    </button>
                    <a href="{{ route('tickets.index') }}"
                       class="sm:w-auto px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold text-center transition-colors">
                        Batal
                    </a>
                </div>
            </div>

        </form>
    </div>

    <!-- HELP CARD -->
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info-circle text-white"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-blue-900 mb-2">Tips Penggunaan Smart Parser</h4>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li>• Copy seluruh chat laporan dari Telegram</li>
                    <li>• Pastikan format mencakup: ID Pelanggan, Nama, ODP, dan Keluhan</li>
                    <li>• Sistem akan otomatis mengisi form dan mendeteksi koordinat ODP</li>
                    <li>• Teknisi akan difilter berdasarkan area ODP yang terdeteksi</li>
                </ul>
            </div>
        </div>
    </div>

</div>

{{-- JAVASCRIPT --}}
@push('scripts')
<script>
// ODP Database (koordinat)
const odpDatabase = {
    'ODP-MTR-FAA/01': { lat: -5.1147, lng: 105.3055, area: 'Metro Pusat' },
    'ODP-MTR-GB/12': { lat: -5.0125, lng: 105.1245, area: 'Gaya Baru' },
    'ODP-MTR-MUL/05': { lat: -5.1250, lng: 105.3210, area: 'Mulyojati' }
};

const odpCoords = @json($odpMarkers ?? []);

// Initialize Leaflet Map
var previewMap = L.map('map-preview').setView([-5.1158, 105.3069], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(previewMap);
var marker = L.marker([-5.1158, 105.3069]).addTo(previewMap);

// Parse Telegram Function
function parseTelegram() {
    const rawText = document.getElementById('telegram_chat').value;

    fetch('{{ route('tickets.parse') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ raw_text: rawText })
    })
    .then(res => res.json())
    .then(res => {
        if (!res.success) {
            alert('❌ Parsing gagal. Pastikan format chat benar.');
            return;
        }

        // Fill form
        document.getElementById('id_pelanggan').value = res.data.id_pelanggan ?? '';
        document.getElementById('nama_pelanggan').value = res.data.nama_pelanggan ?? '';
        document.getElementById('odp').value = res.data.id_odp ?? '';
        document.getElementById('jenis_gangguan').value = res.data.jenis_gangguan ?? '';

        // Trigger coordinate detection
        setCoordinates();
        
        // Show success notification
        showNotification('✓ Data berhasil diekstrak!', 'success');
    })
    .catch(() => {
        alert('⚠ Server error. Coba lagi.');
    });
}

// Set Coordinates from ODP
function setCoordinates() {
    const odpInput = document.getElementById('odp').value.toUpperCase();
    const geoStatus = document.getElementById('geo_status');
    const areaAlert = document.getElementById('area_alert');

    // Check dummy database
    if (odpDatabase[odpInput]) {
        const { lat, lng } = odpDatabase[odpInput];
        document.getElementById('lat_odp').value = lat;
        document.getElementById('lng_odp').value = lng;
        updatePreviewMap(lat, lng);
        geoStatus.classList.remove('hidden');
        areaAlert.classList.remove('hidden');
        return;
    }

    // Check from Laravel data
    if (odpCoords[odpInput]) {
        const { lat, lng } = odpCoords[odpInput];
        document.getElementById('lat_odp').value = lat;
        document.getElementById('lng_odp').value = lng;
        updatePreviewMap(lat, lng);
        geoStatus.classList.remove('hidden');
        areaAlert.classList.remove('hidden');
    } else {
        geoStatus.classList.add('hidden');
        areaAlert.classList.add('hidden');
    }
}

// Update Map Preview
function updatePreviewMap(lat, lng) {
    var newLatLng = new L.LatLng(lat, lng);
    marker.setLatLng(newLatLng);
    previewMap.panTo(newLatLng);
    previewMap.setZoom(15);
}

// Notification Helper
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-4 rounded-xl shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } text-white font-bold animate-slide-in`;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

// Event Listeners
document.getElementById('odp').addEventListener('input', setCoordinates);

document.getElementById('teknisi_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const lat = selected.getAttribute('data-lat');
    const lng = selected.getAttribute('data-lng');

    if (lat && lng) {
        updatePreviewMap(lat, lng);
    }
});
</script>
@endpush
@endsection