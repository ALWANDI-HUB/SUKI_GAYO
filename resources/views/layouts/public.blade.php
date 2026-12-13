<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" x-data="{ mobileMenuOpen: false }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', $globalSiteName . ' — ' . $globalTagline)</title>
    <meta name="description" content="@yield('description', 'SUKI GAYO menghadirkan kopi specialty grade terbaik dari dataran tinggi Gayo, Aceh. Traceability penuh dari petani hingga cangkir.')">
    @yield('meta')

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', $globalSiteName)">
    <meta property="og:description" content="@yield('og_description', 'Kopi Gayo Specialty dari Aceh')">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $globalSiteName }}">
    @yield('og_image')

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('head')
</head>
<body class="min-h-screen flex flex-col">

    {{-- Navigation --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-100 shadow-sm">
        <nav class="container-site">
            <div class="flex items-center justify-between h-16 lg:h-18">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background-color: #1B4332;">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 8h1a4 4 0 010 8h-1"/>
                            <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                            <line x1="6" y1="2" x2="6" y2="4"/>
                            <line x1="10" y1="2" x2="10" y2="4"/>
                            <line x1="14" y1="2" x2="14" y2="4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-display font-bold text-lg leading-none" style="color: #1B4332;">SUKI GAYO</div>
                        <div class="text-xs font-medium leading-none mt-0.5" style="color: #D4A373; letter-spacing: 0.08em;">SPECIALTY COFFEE</div>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <ul class="hidden lg:flex items-center gap-1">
                    <li>
                        <a href="{{ route('home') }}"
                           class="px-4 py-2 rounded-md text-sm font-medium transition-colors hover:bg-gray-50 {{ request()->routeIs('home') ? 'text-forest-600 font-semibold' : 'text-gray-700' }}"
                           style="{{ request()->routeIs('home') ? 'color: #1B4332;' : '' }}">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}"
                           class="px-4 py-2 rounded-md text-sm font-medium transition-colors hover:bg-gray-50 {{ request()->routeIs('products.*') ? 'text-forest-600 font-semibold' : 'text-gray-700' }}"
                           style="{{ request()->routeIs('products.*') ? 'color: #1B4332;' : '' }}">
                            Katalog Kopi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('articles.index') }}"
                           class="px-4 py-2 rounded-md text-sm font-medium transition-colors hover:bg-gray-50 {{ request()->routeIs('articles.*') ? 'text-forest-600 font-semibold' : 'text-gray-700' }}"
                           style="{{ request()->routeIs('articles.*') ? 'color: #1B4332;' : '' }}">
                            Wawasan & Panen
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}"
                           class="px-4 py-2 rounded-md text-sm font-medium transition-colors hover:bg-gray-50 {{ request()->routeIs('about') ? 'text-forest-600 font-semibold' : 'text-gray-700' }}"
                           style="{{ request()->routeIs('about') ? 'color: #1B4332;' : '' }}">
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}"
                           class="px-4 py-2 rounded-md text-sm font-medium transition-colors hover:bg-gray-50 {{ request()->routeIs('contact') ? 'text-forest-600 font-semibold' : 'text-gray-700' }}"
                           style="{{ request()->routeIs('contact') ? 'color: #1B4332;' : '' }}">
                            Kontak
                        </a>
                    </li>
                </ul>

                {{-- CTA --}}
                <div class="hidden lg:flex items-center gap-3">
                    <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener" class="btn-gold text-sm py-2 px-5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Hubungi Kami
                    </a>
                </div>

                {{-- Mobile hamburger --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="lg:hidden p-2 rounded-md text-gray-600 hover:bg-gray-100 transition-colors"
                        aria-label="Toggle menu">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="lg:hidden border-t border-gray-100 py-3"
                 x-cloak>
                <ul class="space-y-1">
                    @foreach ([
                        ['route' => 'home', 'label' => 'Beranda'],
                        ['route' => 'products.index', 'label' => 'Katalog Kopi'],
                        ['route' => 'articles.index', 'label' => 'Wawasan & Panen'],
                        ['route' => 'about', 'label' => 'Tentang Kami'],
                        ['route' => 'contact', 'label' => 'Kontak'],
                    ] as $item)
                    <li>
                        <a href="{{ route($item['route']) }}"
                           class="block px-4 py-2.5 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-green-800 transition-colors">
                            {{ $item['label'] }}
                        </a>
                    </li>
                    @endforeach
                    <li class="pt-2">
                        <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener"
                           class="btn-whatsapp w-full justify-center text-sm py-2.5">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer style="background-color: #1B4332;">
        <div class="container-site py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

                {{-- Brand --}}
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 8h1a4 4 0 010 8h-1"/>
                                <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                                <line x1="6" y1="2" x2="6" y2="4"/>
                                <line x1="10" y1="2" x2="10" y2="4"/>
                                <line x1="14" y1="2" x2="14" y2="4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-display font-bold text-xl text-white">SUKI GAYO</div>
                            <div class="text-xs font-medium" style="color: #D4A373; letter-spacing: 0.1em;">SPECIALTY COFFEE</div>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-green-100 max-w-sm">
                        {{ $globalTagline }}. Menghadirkan kopi specialty grade terbaik dengan traceability penuh dari dataran tinggi Gayo, Aceh.
                    </p>
                    <div class="mt-5">
                        <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener" class="btn-whatsapp text-sm py-2.5 px-5">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>

                {{-- Navigation --}}
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4 uppercase tracking-wider">Navigasi</h4>
                    <ul class="space-y-2.5">
                        @foreach ([
                            ['route' => 'home', 'label' => 'Beranda'],
                            ['route' => 'products.index', 'label' => 'Katalog Kopi'],
                            ['route' => 'articles.index', 'label' => 'Wawasan & Panen'],
                            ['route' => 'about', 'label' => 'Tentang Kami'],
                            ['route' => 'contact', 'label' => 'Kontak'],
                        ] as $item)
                        <li>
                            <a href="{{ route($item['route']) }}"
                               class="text-sm text-green-200 hover:text-white transition-colors">
                                {{ $item['label'] }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4 uppercase tracking-wider">Kontak</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-gold-400 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #D4A373;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-sm text-green-200">Aceh Tengah, Aceh, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" style="color: #D4A373;">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener"
                               class="text-sm text-green-200 hover:text-white transition-colors">
                                +{{ $globalWhatsappNumber }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div class="border-t border-white/20 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-green-200">
                    &copy; {{ date('Y') }} {{ $globalSiteName }}. All rights reserved.
                </p>
                <p class="text-xs text-green-300">
                    Specialty Coffee from Gayo Highlands, Aceh
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
