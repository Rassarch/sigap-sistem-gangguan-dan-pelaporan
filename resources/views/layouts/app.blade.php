<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tracking Teknisi - SIGAP Telkom')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .pulse-dot {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }
        
        .slide-up {
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Smooth map transitions */
        .leaflet-marker-icon {
            transition: all 0.5s ease-in-out;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    
    <!-- Top Brand Bar -->
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-md mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-200">
                    <i class="fas fa-satellite-dish text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-black text-gray-800 leading-none">SIGAP</h1>
                    <p class="text-[9px] text-gray-500 uppercase tracking-wider font-bold">Telkom Metro</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 bg-green-500 rounded-full pulse-dot"></div>
                <span class="text-xs font-bold text-gray-600">Live</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-8 text-center">
        <p class="text-xs text-gray-400 font-semibold">
            © {{ date('Y') }} Telkom Indonesia - Metro Lampung
        </p>
    </footer>

    @stack('scripts')
</body>
</html>