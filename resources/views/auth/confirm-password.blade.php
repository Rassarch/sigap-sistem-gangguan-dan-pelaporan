<x-guest-layout>
    @section('title', 'Konfirmasi Password')

    <div x-data="{ showPassword: false, isLoading: false }">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shield-alt text-amber-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-black text-gray-800 mb-2 text-center">Area Aman</h2>
            <p class="text-gray-500 text-center text-sm">Konfirmasi password Anda untuk melanjutkan</p>
        </div>

        <!-- Info Alert -->
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
            <div class="flex items-start gap-3">
                <i class="fas fa-lock text-amber-600 mt-0.5"></i>
                <div class="flex-1 text-sm">
                    <p class="font-bold text-amber-900 mb-1">Verifikasi Diperlukan</p>
                    <p class="text-amber-800 text-xs">
                        Ini adalah area sensitif dari aplikasi. Silakan konfirmasi password Anda sebelum melanjutkan untuk keamanan akun.
                    </p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" @submit="isLoading = true">
            @csrf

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
                           autofocus
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all pr-12"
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

            <!-- Submit Button -->
            <button type="submit" 
                    :disabled="isLoading"
                    class="w-full bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white font-bold py-4 rounded-xl shadow-lg shadow-amber-200 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3 mb-6">
                <template x-if="!isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        Konfirmasi
                    </span>
                </template>
                <template x-if="isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-spinner fa-spin"></i>
                        Memverifikasi...
                    </span>
                </template>
            </button>

            <!-- Back Link -->
            <div class="text-center">
                <a href="{{ url()->previous() }}" 
                   class="inline-flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-amber-600 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </form>

        <!-- Help Info -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                <div class="text-xs text-blue-800">
                    <p class="font-bold mb-1">Mengapa ini diperlukan?</p>
                    <p class="text-blue-700">
                        Konfirmasi password tambahan melindungi data sensitif dan memastikan bahwa hanya Anda yang dapat mengakses fitur-fitur penting.
                    </p>
                </div>
            </div>
        </div>

    </div>

</x-guest-layout>