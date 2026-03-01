<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Login') - SIGAP Telkom Metro</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .auth-gradient {
            background: #DC2626 !important; /* Fallback warna merah */
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 50%, #991B1B 100%) !important;
            min-height: 100vh;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .pattern-dots {
            background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased">
    
    <div class="min-h-screen flex">
        
        <!-- LEFT SIDE - BRANDING (Hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 auth-gradient pattern-dots relative overflow-hidden">
            
            <!-- Decorative Elements -->
            <div class="absolute top-20 left-20 w-32 h-32 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
                
                <!-- Logo & Brand -->
                <div>
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-2xl">
                            <i class="fas fa-satellite-dish text-red-600 text-3xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-black leading-none">SIGAP</h1>
                            <p class="text-sm text-red-100 font-semibold uppercase tracking-wider">Telkom Metro Lampung</p>
                        </div>
                    </div>
                    
                    <div class="max-w-md">
                        <h2 class="text-4xl font-black mb-4 leading-tight">
                            Sistem Informasi Gangguan & Pelaporan
                        </h2>
                        <p class="text-lg text-red-50 leading-relaxed">
                            Platform terpadu untuk manajemen teknisi lapangan dan monitoring perbaikan gangguan secara real-time.
                        </p>
                    </div>
                </div>

                <!-- Features List -->
                <div class="space-y-4 max-w-md">
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm rounded-xl p-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm">Manajemen Teknisi</h3>
                            <p class="text-xs text-red-100">Kelola tim lapangan dengan efisien</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm rounded-xl p-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm">Tracking Real-Time</h3>
                            <p class="text-xs text-red-100">Pantau lokasi teknisi secara langsung</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm rounded-xl p-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-chart-line text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm">Analytics Dashboard</h3>
                            <p class="text-xs text-red-100">Laporan kinerja dan statistik lengkap</p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-sm text-red-100">
                    <p>© {{ date('Y') }} PT Telkom Indonesia</p>
                    <p class="text-xs mt-1">Metro Lampung Regional Office</p>
                </div>
                
            </div>
        </div>

        <!-- RIGHT SIDE - FORM CONTENT -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-gray-50">
            <div class="w-full max-w-md">
                
                <!-- Mobile Logo (Only on small screens) -->
                <div class="lg:hidden mb-8 text-center">
                    <div class="inline-flex items-center gap-3 bg-white rounded-2xl px-6 py-4 shadow-lg">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-satellite-dish text-white text-xl"></i>
                        </div>
                        <div class="text-left">
                            <h1 class="text-xl font-black text-gray-800 leading-none">SIGAP</h1>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider font-bold">Telkom Metro</p>
                        </div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
                    {{ $slot }}
                </div>

                <!-- Help Text -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-500">
                        Butuh bantuan? Hubungi 
                        <a href="tel:147" class="text-red-600 font-bold hover:text-red-700 transition-colors">147</a>
                    </p>
                </div>

            </div>
        </div>

    </div>

    @stack('scripts')
</body>
</html>