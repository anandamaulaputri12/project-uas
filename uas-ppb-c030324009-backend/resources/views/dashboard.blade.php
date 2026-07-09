<x-app-layout>
    <div class="min-h-screen py-8 relative overflow-hidden" style="background-color: #FFF0F3;">
        <!-- Background decorative vectors -->
        <div class="absolute top-1/4 left-10 w-72 h-72 bg-pink-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-30 -z-10 animate-blob"></div>
        <div class="absolute top-1/3 right-10 w-80 h-80 bg-purple-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-35 -z-10 animate-blob animation-delay-2000"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Card (persis mobile) -->
            <div class="rounded-3xl p-6 sm:p-7 shadow-lg mb-7 flex items-center gap-5 relative overflow-hidden" style="background: linear-gradient(135deg, #F72585 0%, #E91E8C 100%);">
                <div class="absolute right-0 top-0 w-40 h-40 rounded-full opacity-10" style="background: white; transform: translate(30%, -30%);"></div>
                <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center shrink-0 border border-white/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422A12.083 12.083 0 0121 13c0 5.523-4.477 10-9 10S3 18.523 3 13a12.083 12.083 0 012.84-7.578L12 14z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <div class="text-white font-extrabold text-lg sm:text-xl">Selamat Datang, Admin 👋</div>
                    <div class="text-pink-100 text-sm font-medium mt-0.5">Sistem Informasi Pendaftaran Peserta Pelatihan Digital</div>
                </div>
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route('peserta.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 text-xs font-bold text-pink-700 bg-white hover:bg-pink-50 rounded-xl shadow-sm transition-all duration-200">
                        ✨ Tambah Peserta
                    </a>
                    <a href="{{ route('peserta.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 text-xs font-bold text-white bg-white/20 hover:bg-white/30 rounded-xl border border-white/30 transition-all duration-200">
                        Kelola Daftar
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">
                <!-- Stat Card 1 -->
                <div class="bg-white rounded-3xl border border-pink-100 p-7 shadow-sm flex justify-between items-center group hover:shadow-md transition-all">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Peserta Terdaftar</span>
                        <div class="text-5xl font-black text-pink-600 mt-2 tracking-tight">{{ $totalPeserta }}</div>
                        <p class="text-xs text-slate-500 font-semibold mt-2 flex items-center gap-1">
                            <span class="text-emerald-500 font-bold">↑ Aktif</span> dalam sistem database
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 005.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white rounded-3xl border border-pink-100 p-7 shadow-sm flex justify-between items-center group hover:shadow-md transition-all">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Program Pelatihan Aktif</span>
                        <div class="text-5xl font-black text-pink-600 mt-2 tracking-tight">3</div>
                        <p class="text-xs text-slate-500 font-semibold mt-2">Kurikulum Standar Industri</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-white rounded-3xl border border-pink-100 p-7 shadow-sm flex justify-between items-center group hover:shadow-md transition-all">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Metode Pembelajaran</span>
                        <div class="text-xl font-black text-pink-600 mt-3 tracking-tight">Blended / Online</div>
                        <p class="text-xs text-slate-500 font-semibold mt-3">Fleksibel & Terstruktur</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Daftar Peserta Terbaru (persis mobile) -->
            <div class="bg-white rounded-3xl border border-pink-100 p-7 shadow-sm mb-7">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-base font-extrabold text-slate-900">Daftar Peserta Terbaru</h3>
                    <a href="{{ route('peserta.index') }}" class="text-xs font-bold text-pink-600 hover:text-pink-700 transition-colors">Lihat Semua</a>
                </div>
                <div class="space-y-2">
                    @forelse($pesertaTerbaru ?? [] as $index => $peserta)
                    <div class="flex items-center gap-4 p-4 rounded-2xl" style="background-color: #FFF5F7;">
                        <span class="text-sm font-extrabold text-slate-500 w-5 shrink-0">{{ $index + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-slate-800 text-sm truncate">{{ $peserta->nama }}</div>
                            <div class="text-xs text-slate-400 font-medium truncate">{{ $peserta->email }}</div>
                        </div>
                        <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0" style="background-color: #E8F5E9;">
                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-slate-400 font-medium text-sm">Belum ada peserta terdaftar.</div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Info + Program Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Tutorial Card -->
                <div class="bg-white rounded-3xl border border-pink-100 p-7 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="text-xl">🚀</span> Panduan Cepat Kelola Data
                    </h3>
                    <ul class="space-y-3 text-sm text-slate-600 font-medium">
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</span>
                            <span>Akses menu <strong>Kelola Peserta</strong> pada navigation bar atas.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</span>
                            <span>Gunakan fitur <strong>Pencarian Instan</strong> untuk memfilter nama peserta.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</span>
                            <span>Tekan <strong>Edit</strong> untuk memperbarui data, atau <strong>Hapus</strong> untuk menghapus registrasi.</span>
                        </li>
                    </ul>
                </div>

                <!-- Program List Card -->
                <div class="bg-white rounded-3xl border border-pink-100 p-7 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="text-xl">📚</span> Daftar Pelatihan yang Berjalan
                    </h3>
                    <div class="space-y-2.5">
                        <div class="flex justify-between items-center p-3.5 rounded-2xl" style="background-color: #FFF5F7;">
                            <div class="flex items-center gap-3">
                                <div class="w-3 h-3 rounded-full bg-pink-500"></div>
                                <span class="font-semibold text-sm text-slate-800">UI/UX Design Masterclass</span>
                            </div>
                            <span class="text-xs font-bold text-pink-600">50 Kursi</span>
                        </div>
                        <div class="flex justify-between items-center p-3.5 rounded-2xl" style="background-color: #FFF5F7;">
                            <div class="flex items-center gap-3">
                                <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                                <span class="font-semibold text-sm text-slate-800">Flutter Mobile Developer</span>
                            </div>
                            <span class="text-xs font-bold text-purple-600">30 Kursi</span>
                        </div>
                        <div class="flex justify-between items-center p-3.5 rounded-2xl" style="background-color: #FFF5F7;">
                            <div class="flex items-center gap-3">
                                <div class="w-3 h-3 rounded-full bg-pink-500"></div>
                                <span class="font-semibold text-sm text-slate-800">Laravel Web Framework</span>
                            </div>
                            <span class="text-xs font-bold text-pink-600">40 Kursi</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
