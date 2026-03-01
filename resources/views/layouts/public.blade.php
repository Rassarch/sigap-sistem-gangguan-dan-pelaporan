<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Tiket Telkom</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; }
        .telkom-gradient { background: linear-gradient(135deg, #ee1d23 0%, #b31217 100%); }
    </style>
</head>
<body class="antialiased">
    <div class="telkom-gradient h-2 w-full"></div>
    
    <div class="max-w-md mx-auto px-4 py-6">
        <div class="flex justify-center mb-6">
            <div class="text-center">
                <h1 class="text-2xl font-black text-red-600 italic tracking-tighter">Telkom Indonesia</h1>
                <p class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold">Layanan Perbaikan Gangguan</p>
            </div>
        </div>

        @yield('content')

        <div class="mt-8 text-center">
            <p class="text-gray-400 text-[10px] uppercase font-semibold">Butuh bantuan lain? Hubungi 147</p>
            <div class="flex justify-center space-x-4 mt-2 grayscale opacity-50">
                <img src="https://upload.wikimedia.org/wikipedia/id/thumb/c/c4/Telkom_Indonesia_2013.svg/1200px-Telkom_Indonesia_2013.svg.png" class="h-6" alt="Telkom Logo">
            </div>
        </div>
        @push('styles')
        <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        />
        @endpush

        @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        @endpush
    </div>
</body>
</html>