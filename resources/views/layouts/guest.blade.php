<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/KertaRaharja-cropped.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-white selection:bg-emerald-500 selection:text-white">
        <div class="min-h-screen flex">
            <!-- Sisi Kiri: Visual/Gedung (Extreme Premium Design) -->
            <div class="hidden lg:flex lg:w-[60%] relative overflow-hidden bg-slate-900">
                <!-- Image Container (Top 75% only) -->
                <div class="absolute top-0 left-0 right-0 h-[75%] bg-cover bg-center" style="background-image: url('{{ asset('images/login-bg.webp') }}');"></div>
                
                <!-- Dual-layer Overlay for high contrast & mood (Covering full screen, fading up) -->
                <div class="absolute inset-0 bg-emerald-900/20 mix-blend-multiply"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/90 to-transparent"></div>
                
                <!-- Content positioned beautifully at bottom-left -->
                <div class="relative z-10 p-16 flex flex-col justify-end w-full h-full">
                    <div class="max-w-xl">
                        <h1 class="text-5xl font-extrabold text-white mb-6 leading-tight tracking-tight">Melayani dengan<br/><span class="text-emerald-400">Sepenuh Hati.</span></h1>
                        
                        <p class="text-slate-300 text-lg font-light leading-relaxed">Selamat datang di sistem manajemen PT. BPR Kerta Raharja (Perseroda). Solusi terpercaya untuk kemajuan bersama.</p>
                    </div>
                </div>
            </div>

            <!-- Sisi Kanan: Form (Ultra Clean & Minimalist) -->
            <div class="w-full lg:w-[40%] flex flex-col justify-center items-center p-8 sm:p-12 xl:p-24 bg-white relative overflow-hidden">
                <!-- Animated Background subtle glow -->
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-50 rounded-full blur-[100px] opacity-60 pointer-events-none translate-x-1/3 -translate-y-1/3"></div>

                <div class="w-full max-w-sm relative z-10">
                    <!-- Logo without white box, blending perfectly using mix-blend-multiply -->
                    <div class="mb-12 flex justify-center lg:justify-start">
                        <img src="{{ asset('images/logo-burung.webp') }}" alt="BPR Kerta Raharja" class="w-24 h-auto object-contain mix-blend-multiply drop-shadow-sm" />
                    </div>

                    <div class="mb-10 text-center lg:text-left">
                        <h2 class="text-3xl font-bold text-slate-900 tracking-tight mb-2">Selamat Datang</h2>
                        <p class="text-slate-500 text-sm">Masuk untuk melanjutkan ke dasbor Anda.</p>
                    </div>

                    {{ $slot }}

                    <!-- Footer / Copyright -->
                    <div class="mt-12 text-center lg:text-left">
                        <p class="text-xs text-slate-400 font-medium">&copy; {{ date('Y') }} PT. BPR Kerta Raharja (Perseroda).</p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
