<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="text-center pb-2">
            <h3 class="text-2xl font-black text-slate-900">Daftar Akun Baru</h3>
            <p class="text-sm text-slate-500 font-medium mt-1">Registrasi untuk menjadi peserta pelatihan</p>
        </div>

        <!-- Nama -->
        <div>
            <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
            <div class="relative">
                <input id="nama" 
                       type="text" 
                       name="nama" 
                       value="{{ old('nama') }}" 
                       required 
                       autofocus 
                       class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400 @error('nama') border-red-500 @enderror"
                       placeholder="Nama Lengkap Anda">
            </div>
            @error('nama')
                <p class="text-xs text-red-500 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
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
                       class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400 @error('email') border-red-500 @enderror"
                       placeholder="nama@email.com">
            </div>
            @error('email')
                <p class="text-xs text-red-500 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="new-password"
                       class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400 @error('password') border-red-500 @enderror"
                       placeholder="Minimal 6 Karakter">
            </div>
            @error('password')
                <p class="text-xs text-red-500 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Konfirmasi Sandi</label>
            <div class="relative">
                <input id="password_confirmation" 
                       type="password" 
                       name="password_confirmation" 
                       required 
                       class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400"
                       placeholder="Ulangi Kata Sandi">
            </div>
        </div>

        <!-- Action Button -->
        <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 text-white font-bold text-sm tracking-wide shadow-lg shadow-pink-100 hover:shadow-pink-200 transition-all duration-200 hover:-translate-y-0.5">
            Daftar Akun Baru
        </button>

        <!-- Login Link -->
        <div class="text-center pt-2">
            <p class="text-xs text-slate-500 font-semibold">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-pink-600 hover:text-pink-700 font-bold transition-colors">
                    Masuk di Sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>


