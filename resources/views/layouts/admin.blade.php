<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))" :class="{ 'dark': darkMode }">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIGAP Telkom Metro</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        
        .sidebar-transition {
            transition: width 300ms cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .text-fade {
            transition: opacity 200ms ease-in-out;
        }
        
        .tooltip {
            position: absolute;
            left: 100%;
            margin-left: 0.75rem;
            padding: 0.5rem 0.75rem;
            background: #1F2937;
            color: white;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 200ms;
            z-index: 100;
        }
        
        .nav-item:hover .tooltip {
            opacity: 1;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #E5E7EB;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #D1D5DB;
        }

        .dark body { background-color: #0f172a; color: #f8fafc; }
        * { transition: background-color 0.3s ease, border-color 0.3s ease; }
    </style>
    
    @stack('styles')
</head>

<body class="bg-gray-50 font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-100" x-data="{ 
    sidebarOpen: true, 
    mobileMenuOpen: false,
    searchOpen: false,
    notificationOpen: false,
    profileOpen: false 
}" @click.away="notificationOpen = false; profileOpen = false">
    
    <div class="flex min-h-screen">
        
        <!-- SIDEBAR -->
        <aside 
            :class="sidebarOpen ? 'w-64' : 'w-20'"
            class="sidebar-transition fixed left-0 top-0 h-screen bg-white border-r border-gray-200 z-40 flex flex-col shadow-sm hidden lg:flex">
            
            <!-- Logo -->
            <div class="h-16 flex items-center justify-center border-b border-gray-200 px-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-red-200">
                        <i class="fas fa-satellite-dish text-white text-lg"></i>
                    </div>
                    <div x-show="sidebarOpen" x-transition class="text-fade">
                        <h2 class="text-xl font-black text-gray-800 leading-none">SIGAP</h2>
                        <p class="text-[9px] text-gray-400 uppercase tracking-wider font-bold">Telkom Metro</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 p-3 overflow-y-auto custom-scrollbar">
                <div class="space-y-1">
                    
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                       class="nav-item relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('dashboard') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50' }}">
                        <i class="fas fa-home text-lg {{ request()->routeIs('dashboard') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i>
                        <span x-show="sidebarOpen" x-transition class="text-fade font-semibold text-sm">Dashboard</span>
                        <div x-show="!sidebarOpen" class="tooltip">Dashboard</div>
                    </a>
                    
                    <!-- Tickets -->
                    <a href="{{ route('tickets.index') }}" 
                       class="nav-item relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('tickets.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50' }}">
                        <i class="fas fa-ticket-alt text-lg {{ request()->routeIs('tickets.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i>
                        <span x-show="sidebarOpen" x-transition class="text-fade font-semibold text-sm">Semua Tiket</span>
                        <div x-show="!sidebarOpen" class="tooltip">Semua Tiket</div>
                    </a>
                    
                    <!-- Technicians -->
                    <a href="{{ route('technicians.index') }}" 
                       class="nav-item relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('technicians.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50' }}">
                        <i class="fas fa-users text-lg {{ request()->routeIs('technicians.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-red-500' }}"></i>
                        <span x-show="sidebarOpen" x-transition class="text-fade font-semibold text-sm">Teknisi</span>
                        <div x-show="!sidebarOpen" class="tooltip">Teknisi</div>
                    </a>
                    
                    <div x-show="sidebarOpen" x-transition class="text-fade px-4 pt-4 pb-2">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tools</p>
                    </div>
                    
                    <!-- Settings -->
                    <a href="{{ route('admin.settings') }}" 
                       class="nav-item relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all group text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-cog text-lg text-gray-400 group-hover:text-red-500"></i>
                        <span x-show="sidebarOpen" x-transition class="text-fade font-semibold text-sm">Pengaturan</span>
                        <div x-show="!sidebarOpen" class="tooltip">Pengaturan</div>
                    </a>
                    
                    <!-- Help -->
                    <a href="{{ route('admin.help') }}" 
                       class="nav-item relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all group text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-question-circle text-lg text-gray-400 group-hover:text-red-500"></i>
                        <span x-show="sidebarOpen" x-transition class="text-fade font-semibold text-sm">Bantuan</span>
                        <div x-show="!sidebarOpen" class="tooltip">Bantuan</div>
                    </a>
                    
                </div>
            </nav>
            
            <!-- Upgrade Pro Card (Only when expanded) -->
            {{-- <div x-show="sidebarOpen" x-transition class="text-fade p-3">
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-5 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-red-500/20 rounded-full -translate-y-10 translate-x-10"></div>
                    <h3 class="font-bold text-sm mb-1 relative z-10">Upgrade Pro</h3>
                    <p class="text-xs text-gray-300 mb-4 relative z-10">Dapatkan fitur advanced analytics</p>
                    <button class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2.5 rounded-lg transition-colors relative z-10">
                        Upgrade $30
                    </button>
                </div>
            </div> --}}
            
            <!-- Logout -->
            <div class="p-3 border-t border-gray-200">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item relative w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all group text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                        <span x-show="sidebarOpen" x-transition class="text-fade font-semibold text-sm">Keluar</span>
                        <div x-show="!sidebarOpen" class="tooltip">Keluar</div>
                    </button>
                </form>
            </div>
            
        </aside>
        
        <!-- MOBILE SIDEBAR OVERLAY -->
        <div x-show="mobileMenuOpen" 
             x-transition.opacity
             @click="mobileMenuOpen = false"
             class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40 lg:hidden"></div>
        
        <aside x-show="mobileMenuOpen"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               class="fixed left-0 top-0 h-screen w-64 bg-white z-50 lg:hidden shadow-2xl flex flex-col">
            
            <!-- Mobile Logo -->
            <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-200">
                        <i class="fas fa-satellite-dish text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800 leading-none">SIGAP</h2>
                        <p class="text-[9px] text-gray-400 uppercase tracking-wider font-bold">Telkom Metro</p>
                    </div>
                </div>
                <button @click="mobileMenuOpen = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <nav class="flex-1 p-3 overflow-y-auto">
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50' }}">
                        <i class="fas fa-home text-lg"></i>
                        <span class="font-semibold text-sm">Dashboard</span>
                    </a>
                    <a href="{{ route('tickets.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('tickets.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50' }}">
                        <i class="fas fa-ticket-alt text-lg"></i>
                        <span class="font-semibold text-sm">Semua Tiket</span>
                    </a>
                    <a href="{{ route('technicians.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('technicians.*') ? 'bg-red-50 text-red-600' : 'text-gray-600 hover:bg-gray-50' }}">
                        <i class="fas fa-users text-lg"></i>
                        <span class="font-semibold text-sm">Teknisi</span>
                    </a>
                </div>
            </nav>
            
            <!-- Mobile Logout -->
            <div class="p-3 border-t border-gray-200">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                        <span class="font-semibold text-sm">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- MAIN CONTENT -->
        <main :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'" class="sidebar-transition flex-1 flex flex-col min-h-screen">
            
            <!-- HEADER -->
            <header class="sticky top-0 z-30 bg-white border-b border-gray-200 h-16">
                <div class="h-full px-4 lg:px-6 flex items-center justify-between gap-4">
                    
                    <!-- Left: Toggle + Search -->
                    <div class="flex items-center gap-3">
                        <!-- Mobile Menu Toggle -->
                        <button @click="mobileMenuOpen = true" class="lg:hidden text-gray-600 hover:text-red-600">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Desktop Sidebar Toggle -->
                        <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:block text-gray-600 hover:text-red-600 transition-colors">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Search Bar -->
                        {{-- <div class="hidden md:flex items-center bg-gray-50 rounded-xl px-4 py-2 gap-2 w-80">
                            <i class="fas fa-search text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Cari tiket, teknisi..." class="bg-transparent border-none outline-none text-sm w-full placeholder-gray-400">
                        </div> --}}
                    </div>
                    
                    <!-- Right: Date + Notifications + Profile -->
                    <div class="flex items-center gap-3">
                        
                        <!-- Date Display -->
                        <div class="hidden lg:block text-right mr-2">
                            <p class="text-xs font-bold text-gray-700">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
                            <p class="text-[10px] text-gray-400">{{ \Carbon\Carbon::now()->format('H:i') }} WIB</p>
                        </div>
                        
                        <!-- Mobile Search -->
                        <button class="md:hidden text-gray-600 hover:text-red-600">
                            <i class="fas fa-search text-lg"></i>
                        </button>
                        
                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="relative text-gray-600 hover:text-red-600 transition-colors">
                                <i class="fas fa-bell text-lg"></i>
                                <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">3</span>
                            </button>
                            
                            <!-- Notification Dropdown -->
                            <div x-show="open" 
                                 x-transition
                                 @click.away="open = false"
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                                <div class="p-4 border-b border-gray-100">
                                    <h3 class="font-bold text-sm text-gray-800">Notifikasi</h3>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <a href="#" class="block p-4 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="flex gap-3">
                                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-sm font-semibold text-gray-800">Massive Outage Terdeteksi</p>
                                                <p class="text-xs text-gray-500 mt-1">5 tiket baru di area ODP-123</p>
                                                <p class="text-xs text-gray-400 mt-1">2 menit lalu</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="block p-4 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="flex gap-3">
                                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                <i class="fas fa-check-circle text-green-600"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-sm font-semibold text-gray-800">Tiket Diselesaikan</p>
                                                <p class="text-xs text-gray-500 mt-1">TKT-001234 telah resolved</p>
                                                <p class="text-xs text-gray-400 mt-1">15 menit lalu</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <a href="#" class="block p-3 text-center text-xs font-bold text-red-600 hover:bg-red-50 border-t border-gray-100">
                                    Lihat Semua Notifikasi
                                </a>
                            </div>
                        </div>
                        
                        <!-- Profile -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 hover:bg-gray-50 rounded-xl px-2 py-1.5 transition-colors">
                                <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="hidden sm:block text-left">
                                    <p class="text-xs font-bold text-gray-800 leading-none">{{ Auth::user()->name ?? 'Admin' }}</p>
                                    <p class="text-[10px] text-gray-400 uppercase">Administrator</p>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400 hidden sm:block"></i>
                            </button>
                            
                            <!-- Profile Dropdown -->
                            <div x-show="open"
                                 x-transition
                                 @click.away="open = false"
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                                <div class="p-4 border-b border-gray-100">
                                    <p class="font-bold text-sm text-gray-800">{{ Auth::user()->name ?? 'Admin' }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email ?? 'admin@telkom.co.id' }}</p>
                                </div>
                                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50">
                                    <i class="fas fa-user text-gray-400"></i>
                                    <span class="text-sm font-medium text-gray-700">Profil Saya</span>
                                </a>
                                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                    <i class="fas fa-cog text-gray-400"></i>
                                    <span class="text-sm font-medium text-gray-700">Pengaturan</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-red-50 text-red-600">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span class="text-sm font-medium">Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </header>

            @if(session('success'))
            <div class="fixed top-20 right-4 z-50 animate-slide-in">
                <div class="bg-green-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
                    <i class="fas fa-check-circle text-xl"></i>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="fixed top-20 right-4 z-50 animate-slide-in">
                <div class="bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-xl"></i>
                    <span class="font-bold">{{ session('error') }}</span>
                </div>
            </div>
            @endif
            
            <!-- CONTENT -->
            <div class="flex-1 p-4 lg:p-6">
                @yield('content')
            </div>
            
        </main>
        
    </div>
    
    @stack('scripts')
</body>
</html>