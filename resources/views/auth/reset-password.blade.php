<x-guest-layout>
    @section('title', 'Reset Password')

    <div x-data="resetPasswordForm()">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shield-alt text-green-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-black text-gray-800 mb-2 text-center">Buat Password Baru</h2>
            <p class="text-gray-500 text-center">Masukkan password baru yang aman untuk akun Anda</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" @submit="isLoading = true">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address (Read-only) -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-envelope text-gray-400 mr-1"></i> Email
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $request->email) }}"
                       required 
                       readonly
                       class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 cursor-not-allowed">
                @error('email')
                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror
            </div>

            <!-- New Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-lock text-gray-400 mr-1"></i> Password Baru
                </label>
                <div class="relative">
                    <input :type="showPassword ? 'text' : 'password'" 
                           id="password"
                           name="password"
                           required 
                           autocomplete="new-password"
                           @input="checkPasswordStrength($event.target.value)"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all pr-12"
                           placeholder="Minimal 8 karakter">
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
                
                <!-- Password Strength Indicator -->
                <div class="mt-3" x-show="passwordStrength > 0">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full transition-all duration-300 rounded-full"
                                 :class="{
                                     'bg-red-500 w-1/4': passwordStrength === 1,
                                     'bg-orange-500 w-1/2': passwordStrength === 2,
                                     'bg-yellow-500 w-3/4': passwordStrength === 3,
                                     'bg-green-500 w-full': passwordStrength === 4
                                 }">
                            </div>
                        </div>
                        <span class="text-xs font-bold"
                              :class="{
                                  'text-red-600': passwordStrength === 1,
                                  'text-orange-600': passwordStrength === 2,
                                  'text-yellow-600': passwordStrength === 3,
                                  'text-green-600': passwordStrength === 4
                              }"
                              x-text="passwordStrengthText">
                        </span>
                    </div>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-lock text-gray-400 mr-1"></i> Konfirmasi Password
                </label>
                <div class="relative">
                    <input :type="showConfirmPassword ? 'text' : 'password'" 
                           id="password_confirmation"
                           name="password_confirmation"
                           required 
                           autocomplete="new-password"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all pr-12"
                           placeholder="Ketik ulang password baru">
                    <button type="button" 
                            @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                @error('password_confirmation')
                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </p>
                @enderror
            </div>

            <!-- Password Requirements -->
            <div class="mb-6 bg-gray-50 rounded-xl p-4">
                <p class="text-xs font-bold text-gray-700 mb-2">Password harus mengandung:</p>
                <ul class="space-y-1 text-xs text-gray-600">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        Minimal 8 karakter
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        Kombinasi huruf besar dan kecil
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        Minimal 1 angka
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        Karakter khusus (@, #, $, dll)
                    </li>
                </ul>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    :disabled="isLoading"
                    class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 rounded-xl shadow-lg shadow-green-200 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3 mb-6">
                <template x-if="!isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        Reset Password
                    </span>
                </template>
                <template x-if="isLoading">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-spinner fa-spin"></i>
                        Memproses...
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

    </div>

    @push('scripts')
    <script>
        function resetPasswordForm() {
            return {
                showPassword: false,
                showConfirmPassword: false,
                isLoading: false,
                passwordStrength: 0,
                passwordStrengthText: '',
                
                checkPasswordStrength(password) {
                    let strength = 0;
                    
                    if (password.length >= 8) strength++;
                    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
                    if (/\d/.test(password)) strength++;
                    if (/[^a-zA-Z0-9]/.test(password)) strength++;
                    
                    this.passwordStrength = strength;
                    
                    const strengthLabels = ['', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
                    this.passwordStrengthText = strengthLabels[strength];
                }
            }
        }
    </script>
    @endpush

</x-guest-layout>