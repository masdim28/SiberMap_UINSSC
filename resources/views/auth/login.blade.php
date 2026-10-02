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
                <div class="relative rounded-xl">
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl bg-emerald-900/40 border border-emerald-700/60 text-white placeholder-emerald-400/50 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition duration-200 outline-none text-sm" />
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
</x-guest-layout>