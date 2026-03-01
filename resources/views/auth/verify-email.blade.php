<x-guest-layout>
    @section('title', 'Verifikasi Email')

    <div x-data="{ isResending: false }">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-envelope-open-text text-blue-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-black text-gray-800 mb-2 text-center">Verifikasi Email</h2>
            <p class="text-gray-500 text-center text-sm">Kami telah mengirim link verifikasi ke email Anda</p>
        </div>

        <!-- Success Message -->
        @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                <div class="flex-1">
                    <p class="text-sm font-bold text-green-800 mb-1">Link Terkirim!</p>
                    <p class="text-xs text-green-700">
                        Link verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Instructions -->
        <div class="mb-6 p-6 bg-gradient-to-br from-gray-50 to-white border border-gray-200 rounded-2xl">
            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-black">1</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 text-sm mb-1">Cek Email Anda</h3>
                        <p class="text-xs text-gray-600">Buka inbox email yang Anda daftarkan</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-black">2</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 text-sm mb-1">Klik Link Verifikasi</h3>
                        <p class="text-xs text-gray-600">Klik tombol atau link dalam email untuk verifikasi</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-black">3</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 text-sm mb-1">Mulai Menggunakan</h3>
                        <p class="text-xs text-gray-600">Setelah terverifikasi, Anda dapat mengakses sistem</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col gap-3 mb-6">
            
            <!-- Resend Button -->
            <form method="POST" action="{{ route('verification.send') }}" @submit="isResending = true">
                @csrf
                <button type="submit" 
                        :disabled="isResending"
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3">
                    <template x-if="!isResending">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Ulang Email Verifikasi
                        </span>
                    </template>
                    <template x-if="isResending">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-spinner fa-spin"></i>
                            Mengirim...
                        </span>
                    </template>
                </button>
            </form>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-4 rounded-xl transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-sign-out-alt"></i>
                    Keluar
                </button>
            </form>

        </div>

        <!-- Help Info -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-lightbulb text-amber-600 mt-0.5"></i>
                <div class="text-xs text-amber-800">
                    <p class="font-bold mb-1">Tidak menerima email?</p>
                    <ul class="space-y-1 text-amber-700">
                        <li>• Cek folder spam/junk email Anda</li>
                        <li>• Pastikan email yang didaftarkan benar</li>
                        <li>• Tunggu beberapa menit lalu kirim ulang</li>
                        <li>• Hubungi administrator jika masih bermasalah</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</x-guest-layout>