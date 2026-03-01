<x-guest-layout>
    @section('title', 'Login')

    <div x-data="loginForm()">
        
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-black text-gray-800 mb-2">Selamat Datang</h2>
            <p class="text-gray-500">Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600"></i>
                <p class="text-sm font-semibold text-green-800">{{ session('status') }}</p>
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" @submit="isLoading = true">
            @csrf

            <!-- Email Address -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-envelope text-gray-400 mr-1"></i> Email
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       required 
                       autofocus 
                       autocomplete="username"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                       placeholder="nama@telkom.co.id">
                @error('email')
                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-lock text-gray-400 mr-1"></i> Password
                </label>
                <div class="relative">
                    <input :type="showPassword ? 'text' : 'password'" 
                           id="password"
                           name="password"
                           required 
                           autocomplete="current-password"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all pr-12"
                           placeholder="Masukkan password Anda">
                    <button type="button" 
                            @click="showPassword = !showPassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                @error('password')
                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" 
                           name="remember" 
                           class="w-4 h-4 text-red-600 bg-gray-50 border-gray-300 rounded focus:ring-red-500 focus:ring-2 transition-all">
                    <span class="ml-2 text-sm font-medium text-gray-700">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" 
                   class="text-sm font-bold text-red-600 hover:text-red-700 transition-colors">
                    Lupa password?
                </a>
                @endif
            </div>

            <!-- Login Button -->
            <button type="submit" 
                    :disabled="isLoading"
                    class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-4 rounded-xl shadow-lg shadow-red-200 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3">
                <template x-if="!isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        Masuk
                    </span>
                </template>
                <template x-if="isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-spinner fa-spin"></i>
                        Memproses...
                    </span>
                </template>
            </button>

        </form>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                <div class="text-xs text-blue-800">
                    <p class="font-bold mb-1">Informasi Akses</p>
                    <ul class="space-y-1 text-blue-700">
                        <li>• Akun hanya dibuat oleh administrator</li>
                        <li>• Gunakan email yang terdaftar di sistem</li>
                        <li>• Hubungi admin jika lupa kredensial</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function loginForm() {
            return {
                showPassword: false,
                isLoading: false
            }
        }
    </script>
    @endpush

</x-guest-layout>