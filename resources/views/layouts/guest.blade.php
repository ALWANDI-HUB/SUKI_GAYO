<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Masuk — SUKI GAYO Specialty Coffee' }}</title>

        <!-- Google Fonts: Playfair Display & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-[#FDFBF7] min-h-full selection:bg-[#1B4332] selection:text-white">
        @if ($fullBleed)
            {{ $slot }}
        @else
            <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
                {{-- Decorative background glow --}}
                <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#1B4332]/5 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-[#D4A373]/10 blur-3xl pointer-events-none"></div>

                {{-- Brand Header --}}
                <div class="mb-8 text-center">
                    <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-2 group transition-transform hover:scale-105 duration-200">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-md transition-all duration-300 group-hover:shadow-lg" style="background-color: #1B4332;">
                            <svg class="w-6 h-6 text-[#D4A373]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 8h1a4 4 0 010 8h-1"/>
                                <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                                <line x1="6" y1="2" x2="6" y2="4"/>
                                <line x1="10" y1="2" x2="10" y2="4"/>
                                <line x1="14" y1="2" x2="14" y2="4"/>
                            </svg>
                        </div>
                        <div class="font-display font-bold text-xl tracking-tight" style="color: #1B4332;">SUKI GAYO</div>
                        <div class="text-[11px] font-semibold tracking-widest uppercase" style="color: #D4A373;">SPECIALTY COFFEE</div>
                    </a>
                </div>

                {{-- Content Card --}}
                <div class="w-full sm:max-w-md bg-white border border-gray-100 rounded-3xl shadow-xl shadow-stone-200/50 p-8 sm:p-10 relative z-10 backdrop-blur-sm">
                    {{ $slot }}
                </div>

                {{-- Footer link --}}
                <div class="mt-8 text-center text-sm text-gray-500">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-medium hover:text-[#1B4332] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        @endif
    </body>
</html>
