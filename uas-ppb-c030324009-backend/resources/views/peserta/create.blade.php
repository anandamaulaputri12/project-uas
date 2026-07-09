<x-app-layout>
    <div class="min-h-screen relative overflow-hidden" style="background-color: #FFF0F3;">
        <!-- Decorative blobs -->
        <div class="absolute top-1/4 left-10 w-72 h-72 bg-pink-200/20 rounded-full mix-blend-multiply filter blur-3xl opacity-30 -z-10 animate-blob"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-purple-200/20 rounded-full mix-blend-multiply filter blur-3xl opacity-35 -z-10 animate-blob animation-delay-2000"></div>

        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-10">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('peserta.index') }}" class="inline-flex items-center text-sm font-bold text-pink-600 hover:text-pink-700 transition-colors gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Daftar Peserta
                </a>
            </div>

            <!-- Card Container -->
            <div class="bg-white rounded-3xl border border-pink-100 p-8 sm:p-10 shadow-xl" style="box-shadow: 0 8px 40px rgba(247, 37, 133, 0.10);">
                <!-- Title -->
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">✨ Tambah Peserta Pelatihan Baru</h2>
                    <p class="text-slate-500 text-sm font-medium mt-1">Lengkapi seluruh informasi diri peserta di bawah ini.</p>
                </div>

                <!-- Section Label (seperti mobile) -->
                <div class="mb-5">
                    <span class="text-xs font-extrabold text-pink-600 uppercase tracking-widest">Informasi Peserta</span>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 rounded-2xl">
                        <strong class="text-rose-800 text-sm font-bold">Terjadi kesalahan input:</strong>
                        <ul class="list-disc list-inside text-xs text-rose-700 font-semibold mt-2 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peserta.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nomor Identitas -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        </div>
                        <input type="text" id="nomor_identitas" name="nomor_identitas"
                               value="{{ old('nomor_identitas') }}" required
                               placeholder="Nomor Identitas (KTP / NIK)"
                               class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" id="nama" name="nama"
                               value="{{ old('nama') }}" required
                               placeholder="Nama Lengkap"
                               class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Tempat Lahir -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <input type="text" id="tempat_lahir" name="tempat_lahir"
                               value="{{ old('tempat_lahir') }}" required
                               placeholder="Tempat Lahir"
                               class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                               value="{{ old('tanggal_lahir') }}" required
                               class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 text-slate-600">
                    </div>

                    <!-- Agama -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <select id="agama" name="agama" required
                                class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 appearance-none">
                            <option value="">Agama</option>
                            <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="relative">
                        <div class="absolute left-4 top-5 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <textarea id="alamat" name="alamat" rows="3" required
                                  placeholder="Alamat Lengkap"
                                  class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 placeholder:text-slate-400 resize-none">{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <input type="text" id="no_telepon" name="no_telepon"
                               value="{{ old('no_telepon') }}" required
                               placeholder="Nomor Telepon"
                               class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Email -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}" required
                               placeholder="Email"
                               class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Program Pelatihan -->
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <select id="pelatihan" name="pelatihan" required
                                class="w-full rounded-2xl border border-pink-100 focus:border-pink-400 focus:ring focus:ring-pink-200/50 bg-pink-50/30 text-sm py-4 pl-12 pr-4 transition-all duration-200 appearance-none">
                            <option value="">-- Pilih Program Pelatihan --</option>
                            <option value="UI/UX Design Masterclass" {{ old('pelatihan') == 'UI/UX Design Masterclass' ? 'selected' : '' }}>UI/UX Design Masterclass</option>
                            <option value="Flutter Mobile Developer" {{ old('pelatihan') == 'Flutter Mobile Developer' ? 'selected' : '' }}>Flutter Mobile Developer</option>
                            <option value="Laravel Web Framework" {{ old('pelatihan') == 'Laravel Web Framework' ? 'selected' : '' }}>Laravel Web Framework</option>
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-3 pt-4">
                        <a href="{{ route('peserta.index') }}" class="px-6 py-4 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-2xl transition-all duration-200">
                            Batal
                        </a>
                        <button type="submit" class="flex-1 py-4 text-sm font-extrabold text-white rounded-2xl shadow-lg transition-all duration-200 tracking-wide uppercase" style="background: linear-gradient(135deg, #F72585 0%, #C2185B 100%);">
                            Simpan Data Peserta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


