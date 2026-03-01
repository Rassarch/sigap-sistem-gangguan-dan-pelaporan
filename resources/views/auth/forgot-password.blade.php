<x-guest-layout>
    @section('title', 'Lupa Password')

    <div x-data="{ isLoading: false }">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-key text-red-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-black text-gray-800 mb-2 text-center">Lupa Password?</h2>
            <p class="text-gray-500 text-center">Jangan khawatir, kami akan kirimkan link reset ke email Anda</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                <div class="flex-1">
                    <p class="text-sm font-bold text-green-800 mb-1">Email Terkirim!</p>
                    <p class="text-xs text-green-700">{{ session('status') }}</p>
                </div>
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" @submit="isLoading = true">
            @csrf

            <!-- Email Address -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-envelope text-gray-400 mr-1"></i> Email Terdaftar
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       required 
                       autofocus
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                       placeholder="nama@telkom.co.id">
                @error('email')
                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    :disabled="isLoading"
                    class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-4 rounded-xl shadow-lg shadow-red-200 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3 mb-6">
                <template x-if="!isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Link Reset Password
                    </span>
                </template>
                <template x-if="isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-spinner fa-spin"></i>
                        Mengirim...
                    </span>
                </template>
            </button>

            <!-- Back to Login -->
            <div class="text-center">
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-red-600 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Login
                </a>
            </div>

        </form>

        <!-- Help Info -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-lightbulb text-blue-600 mt-0.5"></i>
                <div class="text-xs text-blue-800">
                    <p class="font-bold mb-1">Tips:</p>
                    <ul class="space-y-1 text-blue-700">
                        <li>• Cek folder spam jika email tidak masuk</li>
                        <li>• Link reset berlaku 60 menit</li>
                        <li>• Hubungi admin jika masih bermasalah</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</x-guest-layout>