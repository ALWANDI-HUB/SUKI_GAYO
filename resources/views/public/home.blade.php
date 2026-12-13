@extends('layouts.public')

@section('title', $globalSiteName . ' — ' . $globalTagline)
@section('description', 'SUKI GAYO menghadirkan kopi specialty grade terbaik dari dataran tinggi Gayo, Aceh. Traceability penuh dari petani hingga cangkir.')

@section('content')

{{-- =====================================================
     HERO SECTION
     ===================================================== --}}
<section class="relative min-h-screen flex items-center overflow-hidden" style="background-color: #1B4332;">

    {{-- Background pattern --}}
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice">
            <defs>
                <pattern id="hero-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                    <circle cx="10" cy="10" r="1.5" fill="white"/>
                </pattern>
            </defs>
            <rect width="100" height="100" fill="url(#hero-pattern)"/>
        </svg>
    </div>

    {{-- Decorative circles --}}
    <div class="absolute top-1/4 right-0 w-96 h-96 rounded-full opacity-10" style="background: radial-gradient(circle, #D4A373, transparent); transform: translate(30%, -20%);"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full opacity-10" style="background: radial-gradient(circle, #D4A373, transparent); transform: translate(-30%, 30%);"></div>

    <div class="container-site relative z-10 py-24">
        <div class="max-w-3xl">
            <div class="animate-fade-in">
                <span class="section-label" style="color: #D4A373;">Specialty Coffee from Gayo Highlands</span>
                <h1 class="font-display font-bold text-white mb-6 mt-2"
                    style="font-size: clamp(2.5rem, 5vw, 4.5rem); line-height: 1.1;">
                    Kopi Gayo<br>
                    <span style="color: #D4A373;">dari Tanah Asalnya</span>
                </h1>
                <p class="text-lg text-green-100/80 mb-10 max-w-2xl leading-relaxed">
                    SUKI GAYO menghadirkan kopi specialty grade terbaik dari dataran tinggi Gayo, Aceh.
                    Setiap biji dipilih dengan cermat, diolah dengan penuh perhatian, dan dapat ditelusuri asal-usulnya.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="btn-gold">
                        Jelajahi Katalog
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener" class="btn-whatsapp">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Hubungi Kami
                    </a>
                </div>
            </div>

            {{-- Stats --}}
            <div class="mt-16 pt-10 border-t border-white/10 grid grid-cols-3 gap-6 animate-slide-up">
                @foreach ([
                    ['value' => '1,500+', 'label' => 'Mdpl Elevasi'],
                    ['value' => 'Specialty', 'label' => 'Grade Kopi'],
                    ['value' => '100%', 'label' => 'Traceable'],
                ] as $stat)
                <div>
                    <div class="text-2xl font-display font-bold text-white">{{ $stat['value'] }}</div>
                    <div class="text-sm text-green-200 mt-1">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-float">
        <div class="w-5 h-8 border-2 border-white/30 rounded-full flex justify-center">
            <div class="w-1 h-2 bg-white/50 rounded-full mt-1.5 animate-bounce"></div>
        </div>
    </div>
</section>

{{-- =====================================================
     BRAND INTRODUCTION
     ===================================================== --}}
<section class="section" style="background-color: #FDFBF7;">
    <div class="container-site">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="section-label" style="color: #B8813A;">Tentang SUKI GAYO</span>
                <h2 class="text-3xl lg:text-4xl font-display font-bold mb-6" style="color: #3E2723;">
                    Dari Dataran Tinggi Gayo<br>ke Cangkir Anda
                </h2>
                <div class="divider-gold"></div>
                <p class="mt-6 text-gray-600 leading-relaxed mb-5">
                    SUKI GAYO berkomitmen menghadirkan kopi terbaik dari kawasan penghasil kopi terkemuka Indonesia —
                    dataran tinggi Gayo, Aceh Tengah. Dengan elevasi yang ideal, iklim yang sempurna, dan tradisi
                    bertani yang kaya, Gayo menghasilkan kopi dengan karakter yang unik dan kompleks.
                </p>
                <p class="text-gray-600 leading-relaxed mb-8">
                    Kami bekerja langsung dengan petani lokal, memastikan praktik pertanian yang berkelanjutan
                    dan kualitas yang terjaga dari kebun hingga pengolahan.
                </p>
                <a href="{{ route('about') }}" class="btn-secondary">
                    Pelajari Lebih Lanjut
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            {{-- Feature cards --}}
            <div class="grid grid-cols-2 gap-4">
                @foreach ([
                    ['icon' => '🌿', 'title' => 'Specialty Grade', 'desc' => 'Kopi dengan SCA score tertinggi, dipilih dengan standar ketat'],
                    ['icon' => '🔍', 'title' => 'Full Traceability', 'desc' => 'Setiap lot dapat ditelusuri asal-usulnya hingga ke farm'],
                    ['icon' => '👨‍🌾', 'title' => 'Direct Farmer', 'desc' => 'Kemitraan langsung dengan petani Gayo terpercaya'],
                    ['icon' => '✨', 'title' => 'Natural Process', 'desc' => 'Pengolahan alami yang menjaga karakter asli kopi'],
                ] as $feature)
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-3">{{ $feature['icon'] }}</div>
                    <h3 class="font-semibold text-sm mb-1" style="color: #3E2723;">{{ $feature['title'] }}</h3>
                    <p class="text-xs text-gray-700 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- =====================================================
     FEATURED COFFEE
     ===================================================== --}}
@if($featuredProducts->count() > 0)
<section class="section" style="background-color: #F7F3EC;">
    <div class="container-site">
        <div class="text-center mb-12">
            <span class="section-label" style="color: #B8813A;">Koleksi Unggulan</span>
            <h2 class="text-3xl lg:text-4xl font-display font-bold" style="color: #3E2723;">Kopi Pilihan Kami</h2>
            <div class="divider-gold mx-auto mt-4"></div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($featuredProducts as $product)
            <article class="card group">
                {{-- Image --}}
                <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
                    @if ($product->primary_image_url)
                    <img src="{{ $product->primary_image_url }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         loading="lazy">
                    @else
                    <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #1B4332, #3E2723);">
                        <svg class="w-16 h-16 text-white/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                            <path d="M17 8h1a4 4 0 010 8h-1"/>
                            <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                        </svg>
                    </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="p-5">
                    <div class="flex flex-wrap gap-1.5 mb-3">
                        @if ($product->variety)
                        <span class="badge badge-green">{{ $product->variety }}</span>
                        @endif
                        @if ($product->processing)
                        <span class="badge badge-gold">{{ $product->processing }}</span>
                        @endif
                    </div>

                    <h3 class="font-display font-bold text-lg mb-2" style="color: #3E2723;">
                        {{ $product->name }}
                    </h3>

                    @if ($product->short_description)
                    <p class="text-sm text-gray-600 leading-relaxed mb-3 line-clamp-2">
                        {{ $product->short_description }}
                    </p>
                    @endif

                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-700 mb-4">
                        @if ($product->origin)
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $product->origin }}
                        </span>
                        @endif
                        @if ($product->elevation)
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l7-7 7 7M5 19l7-7 7 7"/>
                            </svg>
                            {{ $product->elevation }}
                        </span>
                        @endif
                        @if ($product->sca_score)
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                            SCA {{ $product->sca_score }}
                        </span>
                        @endif
                    </div>

                    <a href="{{ route('products.show', $product->slug) }}"
                       class="btn-primary w-full justify-center text-sm py-2.5">
                        Pelajari Produk
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('products.index') }}" class="btn-secondary">
                Lihat Semua Katalog
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- =====================================================
     ORIGIN / GAYO
     ===================================================== --}}
<section class="section section-dark relative overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <svg class="w-full h-full" viewBox="0 0 200 200">
            <defs>
                <pattern id="origin-grid" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M0 40L40 0M-10 10L10-10M30 50L50 30" stroke="white" stroke-width="0.5" fill="none"/>
                </pattern>
            </defs>
            <rect width="200" height="200" fill="url(#origin-grid)"/>
        </svg>
    </div>

    <div class="container-site relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="section-label" style="color: #D4A373;">Origin Story</span>
                <h2 class="text-3xl lg:text-4xl font-display font-bold text-white mb-6">
                    Tanah Gayo,<br>Rumah Kopi Terbaik
                </h2>
                <div class="divider-gold"></div>
                <p class="mt-6 text-green-100/80 leading-relaxed mb-5">
                    Dataran tinggi Gayo terletak di jantung Aceh, pada ketinggian 1.200 – 1.700 meter di atas
                    permukaan laut. Kondisi ini menciptakan iklim yang ideal untuk pertumbuhan kopi specialty
                    dengan kompleksitas rasa yang luar biasa.
                </p>
                <p class="text-green-100/80 leading-relaxed mb-8">
                    Tanah vulkanik yang subur, curah hujan yang merata, dan suhu yang sejuk menghasilkan biji
                    kopi dengan karakter body yang penuh, keasaman yang seimbang, dan aroma yang khas.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    @foreach ([
                        ['value' => '1,200 – 1,700', 'label' => 'Mdpl', 'sub' => 'Elevasi'],
                        ['value' => 'Gayo', 'label' => 'Highlands', 'sub' => 'Origin'],
                        ['value' => 'Arabica', 'label' => 'Variety', 'sub' => 'Kopi'],
                        ['value' => 'Aceh', 'label' => 'Indonesia', 'sub' => 'Lokasi'],
                    ] as $stat)
                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <div class="text-xl font-display font-bold text-white">{{ $stat['value'] }}</div>
                        <div class="text-xs text-green-200 mt-0.5">{{ $stat['label'] }} · {{ $stat['sub'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Flavor wheel visual --}}
            <div class="flex justify-center">
                <div class="relative w-72 h-72 lg:w-80 lg:h-80">
                    <div class="absolute inset-0 rounded-full border-2 border-white/10 flex items-center justify-center">
                        <div class="absolute inset-8 rounded-full border border-white/10 flex items-center justify-center">
                            <div class="absolute inset-8 rounded-full border border-white/10 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-3xl mb-1">☕</div>
                                    <div class="font-display text-white text-sm font-bold">GAYO</div>
                                    <div class="text-xs" style="color: #D4A373;">SPECIALTY</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @foreach ([
                        ['label' => 'Earthy', 'pos' => 'top-0 left-1/2 -translate-x-1/2 -translate-y-1/2'],
                        ['label' => 'Chocolate', 'pos' => 'top-1/4 right-0 translate-x-1/2'],
                        ['label' => 'Spicy', 'pos' => 'bottom-1/4 right-0 translate-x-1/2'],
                        ['label' => 'Herbal', 'pos' => 'bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2'],
                        ['label' => 'Floral', 'pos' => 'bottom-1/4 left-0 -translate-x-1/2'],
                        ['label' => 'Citrus', 'pos' => 'top-1/4 left-0 -translate-x-1/2'],
                    ] as $note)
                    <div class="absolute {{ $note['pos'] }}">
                        <span class="badge badge-gold text-xs px-2 py-1 whitespace-nowrap">{{ $note['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================
     TRACEABILITY / PROCESS
     ===================================================== --}}
<section class="section" style="background-color: #FDFBF7;">
    <div class="container-site">
        <div class="text-center mb-14">
            <span class="section-label" style="color: #B8813A;">Traceability</span>
            <h2 class="text-3xl lg:text-4xl font-display font-bold" style="color: #3E2723;">
                Dari Kebun ke Cangkir
            </h2>
            <div class="divider-gold mx-auto mt-4"></div>
            <p class="mt-5 text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Setiap lot kopi SUKI GAYO dapat ditelusuri penuh — dari petani, kebun,
                proses pengolahan, hingga ke cangkir Anda.
            </p>
        </div>

        <div class="relative">
            {{-- Connection line --}}
            <div class="hidden lg:block absolute top-16 left-0 right-0 h-0.5" style="background: linear-gradient(to right, transparent, #D4A373, transparent); margin: 0 8%;"></div>

            <div class="grid grid-cols-2 lg:grid-cols-5 gap-6">
                @foreach ([
                    ['step' => '01', 'icon' => '🌱', 'title' => 'Farm & Petani', 'desc' => 'Kopi ditanam di kebun petani mitra Gayo'],
                    ['step' => '02', 'icon' => '🍒', 'title' => 'Panen', 'desc' => 'Dipetik tangan saat matang sempurna'],
                    ['step' => '03', 'icon' => '⚙️', 'title' => 'Processing', 'desc' => 'Diolah dengan metode pilihan terbaik'],
                    ['step' => '04', 'icon' => '✅', 'title' => 'QC & Grading', 'desc' => 'Seleksi ketat dan penilaian SCA'],
                    ['step' => '05', 'icon' => '📦', 'title' => 'Siap Kirim', 'desc' => 'Dikemas dan siap ke tangan Anda'],
                ] as $step)
                <div class="text-center group">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-gray-100 bg-white group-hover:shadow-md transition-shadow"
                         style="box-shadow: 0 2px 12px rgba(212,163,115,0.1);">
                        {{ $step['icon'] }}
                    </div>
                    <div class="text-xs font-bold mb-1" style="color: #D4A373; letter-spacing: 0.1em;">{{ $step['step'] }}</div>
                    <h3 class="font-display font-bold text-sm mb-2" style="color: #3E2723;">{{ $step['title'] }}</h3>
                    <p class="text-xs text-gray-700 leading-relaxed">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- =====================================================
     LATEST ARTICLES
     ===================================================== --}}
@if($latestArticles->count() > 0)
<section class="section" style="background-color: #3E2723;">
    <div class="container-site">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-12">
            <div>
                <span class="section-label" style="color: #D4A373;">Wawasan &amp; Panen</span>
                <h2 class="text-3xl lg:text-4xl font-display font-bold text-white">
                    Cerita dari Gayo
                </h2>
            </div>
            <a href="{{ route('articles.index') }}" class="btn-secondary" style="color: #D4A373; border-color: #D4A373;">
                Lihat Semua
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($latestArticles as $article)
            <article class="card group bg-white">
                {{-- Image --}}
                <div class="aspect-[16/9] bg-gray-100 overflow-hidden">
                    @if ($article->featured_image_url)
                    <img src="{{ $article->featured_image_url }}"
                         alt="{{ $article->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         loading="lazy">
                    @else
                    <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #1B4332, #3E2723);">
                        <svg class="w-10 h-10 text-white/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    @endif
                </div>

                <div class="p-5">
                    @if ($article->category)
                    <span class="badge badge-brown mb-3">{{ $article->category }}</span>
                    @endif

                    <h3 class="font-display font-bold mb-2 line-clamp-2" style="color: #3E2723;">
                        {{ $article->title }}
                    </h3>

                    <p class="text-sm text-gray-700 leading-relaxed mb-4 line-clamp-2">
                        {{ $article->excerpt_or_auto }}
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-600">
                        <span>{{ $article->published_at?->translatedFormat('d M Y') ?? '' }}</span>
                        <span>{{ $article->reading_time }} menit baca</span>
                    </div>

                    <a href="{{ route('articles.show', $article->slug) }}"
                       class="mt-4 flex items-center gap-1.5 text-sm font-semibold transition-colors"
                       style="color: #1B4332;">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- =====================================================
     CERTIFICATIONS / TRUST
     ===================================================== --}}
@if($certifications->count() > 0)
<section class="section" style="background-color: #FDFBF7;">
    <div class="container-site">
        <div class="text-center mb-12">
            <span class="section-label" style="color: #B8813A;">Sertifikasi &amp; Kepercayaan</span>
            <h2 class="text-3xl lg:text-4xl font-display font-bold" style="color: #3E2723;">
                Standar & Kualitas Terjamin
            </h2>
            <div class="divider-gold mx-auto mt-4"></div>
        </div>

        <div class="flex flex-wrap justify-center gap-6">
            @foreach ($certifications as $cert)
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-center w-36 hover:shadow-md transition-shadow">
                @if ($cert->logo_url)
                <img src="{{ $cert->logo_url }}" alt="{{ $cert->name }}" class="w-16 h-16 object-contain mx-auto mb-3">
                @else
                <div class="w-16 h-16 mx-auto mb-3 rounded-full flex items-center justify-center" style="background-color: #F0F7F4;">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="#1B4332" stroke-width="1.5">
                        <path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                @endif
                <div class="text-xs font-semibold" style="color: #3E2723;">{{ $cert->name }}</div>
                @if ($cert->issuer)
                <div class="text-xs text-gray-600 mt-0.5">{{ $cert->issuer }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- =====================================================
     CTA WHATSAPP
     ===================================================== --}}
<section class="section" style="background: linear-gradient(135deg, #1B4332 0%, #3E2723 100%);">
    <div class="container-site text-center">
        <div class="max-w-2xl mx-auto">
            <div class="text-5xl mb-6">☕</div>
            <span class="section-label" style="color: #D4A373;">Tertarik dengan Kopi Kami?</span>
            <h2 class="text-3xl lg:text-4xl font-display font-bold text-white mb-5 mt-2">
                Hubungi Kami via WhatsApp
            </h2>
            <p class="text-green-100/80 mb-8 leading-relaxed">
                Tim SUKI GAYO siap membantu Anda mendapatkan informasi lebih lanjut tentang produk,
                origin, dan spesifikasi kopi kami. Tidak ada yang lebih baik dari obrolan langsung.
            </p>
            <a href="{{ $globalWhatsappUrl }}?text={{ urlencode('Halo SUKI GAYO, saya ingin mendapatkan informasi lebih lanjut tentang kopi Anda.') }}"
               target="_blank" rel="noopener"
               class="btn-whatsapp text-lg px-8 py-4">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Mulai Percakapan
            </a>
        </div>
    </div>
</section>

@endsection
