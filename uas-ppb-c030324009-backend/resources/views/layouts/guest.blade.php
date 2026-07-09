<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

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
    <body class="font-sans text-slate-800 antialiased bg-slate-50 relative overflow-x-hidden min-h-screen flex items-center justify-center">
        <!-- Background elements -->
        <div class="absolute top-0 left-0 w-80 h-80 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -z-10 animate-blob"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -z-10 animate-blob animation-delay-2000"></div>
        
        <div class="w-full max-w-md px-6 py-12">
            <!-- Logo Section -->
            <div class="flex flex-col items-center mb-8">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-600 via-purple-600 to-pink-500 flex items-center justify-center shadow-lg shadow-pink-150">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </a>
                <h2 class="text-xl font-extrabold text-slate-900 mt-4 tracking-tight">Portal Pelatihan Digital</h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Sistem Pendaftaran & Informasi</p>
            </div>

            <!-- Content Card -->
            <div class="bg-white/80 backdrop-blur-md rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-2xl shadow-slate-100/70">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>


