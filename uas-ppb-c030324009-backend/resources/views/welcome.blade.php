<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Informasi Pendaftaran Peserta Pelatihan Digital</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased bg-slate-50 text-slate-800 selection:bg-pink-500 selection:text-white overflow-x-hidden">
        
        <!-- Navbar -->
        <header class="sticky top-0 z-50 backdrop-blur-md bg-white/70 border-b border-slate-100 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 sm:h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-pink-600 via-purple-600 to-pink-500 flex items-center justify-center shadow-lg shadow-pink-200">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-slate-900 to-slate-700 tracking-tight text-lg sm:text-xl">AkselerasiDigital</span>
                    </div>

                    <!-- Auth Actions -->
                    <nav class="flex items-center gap-3 sm:gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-pink-600 hover:bg-pink-700 rounded-xl shadow-md shadow-pink-100 hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-pink-600 transition-colors duration-200 px-3 py-2">
                                    Masuk
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 rounded-xl shadow-md shadow-pink-100 hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                                        Daftar Akun
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </nav>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative pt-12 pb-20 sm:pt-20 sm:pb-28 overflow-hidden">
            <!-- Decorative Background Blobs -->
            <div class="absolute top-1/4 left-10 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute top-1/3 right-10 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-25 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-10 left-1/3 w-96 h-96 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-4xl mx-auto">
                    <!-- Badge -->
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-pink-50 text-pink-700 border border-pink-100 mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-pink-600 animate-pulse"></span>
                        Pendaftaran Peserta Angkatan 2026 Dibuka
                    </span>

                    <!-- Main Heading -->
                    <h1 class="text-4xl sm:text-6xl font-black text-slate-900 tracking-tight leading-none mb-6">
                        Kuasai Keahlian Baru di <br class="hidden sm:inline" />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-600 via-purple-600 to-pink-500">Era Transformasi Digital</span>
                    </h1>

                    <!-- Subtext -->
                    <p class="text-base sm:text-xl text-slate-600 mb-10 max-w-2xl mx-auto font-medium leading-relaxed">
                        Sistem Informasi Pendaftaran Peserta Pelatihan Digital memfasilitasi Anda untuk bergabung ke dalam program inkubasi teknologi bersertifikat.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                        <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 rounded-2xl shadow-lg shadow-pink-100 hover:shadow-pink-200 hover:-translate-y-0.5 transition-all duration-200">
                            Daftar Pelatihan Sekarang
                            <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="#courses" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 text-base font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-2xl shadow-sm hover:shadow transition-all duration-200">
                            Lihat Katalog Program
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="border-y border-slate-100 bg-white py-12 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div class="p-4">
                        <div class="text-3xl sm:text-4xl font-extrabold text-pink-600 mb-1">3+</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-500 uppercase tracking-wider">Program Utama</div>
                    </div>
                    <div class="p-4">
                        <div class="text-3xl sm:text-4xl font-extrabold text-purple-600 mb-1">500+</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-500 uppercase tracking-wider">Lulusan Sukses</div>
                    </div>
                    <div class="p-4">
                        <div class="text-3xl sm:text-4xl font-extrabold text-pink-600 mb-1">100%</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-500 uppercase tracking-wider">Pembelajaran Digital</div>
                    </div>
                    <div class="p-4">
                        <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-1">LSP</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-500 uppercase tracking-wider">Kurikulum Standar</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Courses Section -->
        <section id="courses" class="py-20 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mb-4 tracking-tight">Katalog Pelatihan Terpopuler</h2>
                    <p class="text-slate-600 font-medium">Pelajari keterampilan digital yang paling banyak dicari oleh industri saat ini dengan kurikulum intensif terstruktur.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Course 1 -->
                    <div class="group bg-white rounded-3xl border border-slate-100 hover:border-pink-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col hover:-translate-y-1">
                        <div class="p-8 flex-1">
                            <div class="w-12 h-12 rounded-2xl bg-pink-50 flex items-center justify-center text-pink-600 mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-bold bg-pink-50 text-pink-700 mb-4">Desain & Seni</span>
                            <h3 class="text-xl font-bold text-slate-950 mb-3">UI/UX Design Masterclass</h3>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6">Mempelajari metodologi design thinking, pembuatan wireframe, prototyping, dan desain interaktif menggunakan Figma.</p>
                        </div>
                        <div class="px-8 pb-8 pt-0">
                            <div class="border-t border-slate-100 pt-5 flex justify-between items-center">
                                <span class="text-xs font-semibold text-slate-500">Kapasitas: 50 Kursi</span>
                                <span class="text-xs font-bold text-pink-600 group-hover:translate-x-1 transition-transform duration-200 flex items-center gap-1">Daftar <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 2 -->
                    <div class="group bg-white rounded-3xl border border-slate-100 hover:border-purple-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col hover:-translate-y-1">
                        <div class="p-8 flex-1">
                            <div class="w-12 h-12 rounded-2xl bg-purple-50 flex items-center justify-center text-purple-600 mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-bold bg-purple-50 text-purple-700 mb-4">Pemrograman</span>
                            <h3 class="text-xl font-bold text-slate-950 mb-3">Flutter Mobile Developer</h3>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6">Membangun aplikasi mobile cross-platform (Android & iOS) dengan performa tinggi menggunakan SDK Flutter dan bahasa Dart.</p>
                        </div>
                        <div class="px-8 pb-8 pt-0">
                            <div class="border-t border-slate-100 pt-5 flex justify-between items-center">
                                <span class="text-xs font-semibold text-slate-500">Kapasitas: 30 Kursi</span>
                                <span class="text-xs font-bold text-purple-600 group-hover:translate-x-1 transition-transform duration-200 flex items-center gap-1">Daftar <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 3 -->
                    <div class="group bg-white rounded-3xl border border-slate-100 hover:border-pink-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col hover:-translate-y-1">
                        <div class="p-8 flex-1">
                            <div class="w-12 h-12 rounded-2xl bg-pink-50 flex items-center justify-center text-pink-600 mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                            </div>
                            <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-bold bg-pink-50 text-pink-700 mb-4">Pemrograman</span>
                            <h3 class="text-xl font-bold text-slate-950 mb-3">Laravel Web Framework</h3>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6">Mempelajari arsitektur web MVC modern, pengelolaan database, autentikasi, serta pembuatan restful API dengan Laravel 11/12.</p>
                        </div>
                        <div class="px-8 pb-8 pt-0">
                            <div class="border-t border-slate-100 pt-5 flex justify-between items-center">
                                <span class="text-xs font-semibold text-slate-500">Kapasitas: 40 Kursi</span>
                                <span class="text-xs font-bold text-pink-600 group-hover:translate-x-1 transition-transform duration-200 flex items-center gap-1">Daftar <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-100 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-pink-600 to-purple-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="font-bold text-slate-900 tracking-tight">AkselerasiDigital</span>
                    </div>
                    <div class="text-center md:text-right text-xs sm:text-sm text-slate-500 font-medium">
                        <p>© 2026 Sistem Informasi Pendaftaran Peserta Pelatihan Digital.</p>
                        <p class="mt-1">Developed by <span class="text-pink-600 font-semibold">Ananda Maula Putri</span></p>
                    </div>
                </div>
            </div>
        </footer>

    </body>
</html>


