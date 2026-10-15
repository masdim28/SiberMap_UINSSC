<x-guest-layout>
    <div class="w-full max-w-md bg-emerald-950/80 backdrop-blur-xl rounded-2xl shadow-2xl p-8 border border-emerald-700/50 relative overflow-hidden">
        
        <!-- Accent Line Gradasi Hijau Sage & Kuning Gold -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-400 via-teal-300 to-amber-400"></div>

        <!-- Logo & Title Section -->
        <div class="flex flex-col items-center mb-8 text-center">
            <div class="p-3 bg-emerald-900/60 rounded-2xl shadow-inner mb-4 border border-emerald-600/40">
                <!-- Logo UINSSC -->
                <img src="{{ asset('images/Logo UINSSC White.png') }}" alt="Logo SiberMap" class="h-16 w-auto object-contain">
            </div>
            <h2 class="text-2xl font-bold text-white tracking-tight">
                Selamat Datang Admin SiberMap
            </h2>
            <p class="text-sm text-emerald-200/80 mt-1">
                Silakan masuk ke akun Anda untuk melanjutkan
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-emerald-100 mb-1">Alamat Email</label>
                <div class="relative rounded-xl">
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus 
                           autocomplete="username"
                           placeholder="admin@sibermap.com"
                           class="w-full px-4 py-3 rounded-xl bg-emerald-900/40 border border-emerald-700/60 text-white placeholder-emerald-400/50 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition duration-200 outline-none text-sm" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300 text-xs" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-emerald-100 mb-1">Kata Sandi</label>
                <div class="relative rounded-xl flex items-center">
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full pl-4 pr-11 py-3 rounded-xl bg-emerald-900/40 border border-emerald-700/60 text-white placeholder-emerald-400/50 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition duration-200 outline-none text-sm" />
                    
                    <!-- Toggle Password Visibility Button -->
                    <button type="button" 
                            id="toggle-password-btn"
                            onclick="togglePasswordVisibility()" 
                            class="absolute right-3.5 text-emerald-300/70 hover:text-amber-300 focus:outline-none transition-colors p-1"
                            title="Tampilkan / Sembunyikan Kata Sandi"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                        <!-- Eye Icon (Ketika Sandi Tersembunyi) -->
                        <svg id="eye-icon-show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <!-- Eye Slash Icon (Ketika Sandi Terlihat) -->
                        <svg id="eye-icon-hide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300 text-xs" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between text-sm pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" 
                           type="checkbox" 
                           name="remember" 
                           class="rounded bg-emerald-900 border-emerald-700 text-amber-500 shadow-sm focus:ring-amber-400/50 focus:ring-offset-0">
                    <span class="ms-2 text-xs text-emerald-200/80">Ingat Saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-xs text-amber-300 hover:text-amber-200 transition duration-150 font-medium" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Submit Button (Gradasi Hijau-Kuning / Emerald-Amber) -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-emerald-600 via-teal-600 to-amber-500 hover:from-emerald-500 hover:to-amber-400 text-white font-semibold rounded-xl shadow-lg shadow-emerald-950/40 transition duration-200 ease-in-out transform hover:-translate-y-0.5 active:translate-y-0 text-sm tracking-wide">
                    MASUK
                </button>
            </div>
        </form>
    </div>

    <!-- Script Toggle Password Visibility -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeShow = document.getElementById('eye-icon-show');
            const eyeHide = document.getElementById('eye-icon-hide');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeShow.classList.add('hidden');
                eyeHide.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeShow.classList.remove('hidden');
                eyeHide.classList.add('hidden');
            }
        }
    </script>
</x-guest-layout>