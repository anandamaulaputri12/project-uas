<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div class="text-center pb-2">
            <h3 class="text-2xl font-black text-slate-900">Selamat Datang Kembali</h3>
            <p class="text-sm text-slate-500 font-medium mt-1">Masuk untuk mengelola pelatihan Anda</p>
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email</label>
            <div class="relative">
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       autocomplete="username"
                       class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400 @error('email') border-red-500 @enderror"
                       placeholder="nama@email.com">
            </div>
            @error('email')
                <p class="text-xs text-red-500 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-pink-600 hover:text-pink-700 transition-colors" href="{{ route('password.request') }}">
                        Lupa Sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400 @error('password') border-red-500 @enderror"
                       placeholder="••••••••">
            </div>
            @error('password')
                <p class="text-xs text-red-500 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" 
                   type="checkbox" 
                   name="remember"
                   class="rounded-lg border-slate-200 text-pink-600 focus:ring-pink-500 focus:ring-offset-0 w-4.5 h-4.5 transition-colors">
            <span class="ms-2.5 text-xs text-slate-500 font-semibold select-none cursor-pointer" onclick="document.getElementById('remember_me').click()">Ingat Saya di Perangkat Ini</span>
        </div>

        <!-- Action Button -->
        <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 text-white font-bold text-sm tracking-wide shadow-lg shadow-pink-100 hover:shadow-pink-200 transition-all duration-200 hover:-translate-y-0.5">
            Masuk Sekarang
        </button>

        <!-- Register Link -->
        <div class="text-center pt-2">
            <p class="text-xs text-slate-500 font-semibold">
                Belum terdaftar? 
                <a href="{{ route('register') }}" class="text-pink-600 hover:text-pink-700 font-bold transition-colors">
                    Buat Akun Peserta
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>


