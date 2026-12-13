@extends('layouts.public')

@section('title', 'Cerita & Edukasi Kopi Gayo — ' . $globalSiteName)
@section('description', 'Kumpulan cerita perkebunan dataran tinggi Gayo, proses pascapanen, panduan menyeduh, dan traceability dari SUKI GAYO.')

@section('content')

{{-- Hero Header --}}
<section class="py-20 relative overflow-hidden text-white" style="background-color: #1B4332;">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice">
            <defs>
                <pattern id="article-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                    <circle cx="10" cy="10" r="1.5" fill="white"/>
                </pattern>
            </defs>
            <rect width="100" height="100" fill="url(#article-pattern)"/>
        </svg>
    </div>

    <div class="container-site relative z-10 text-center">
        <span class="section-label" style="color: #D4A373;">Jurnal & Edukasi</span>
        <h1 class="text-3xl lg:text-5xl font-serif font-bold text-white mt-2 mb-4">
            Cerita dari Dataran Gayo
        </h1>
        <p class="text-green-100/80 max-w-xl mx-auto text-base sm:text-lg leading-relaxed">
            Menelusuri tanah vulkanik, dedikasi petani, filosofi pengolahan ceri kopi, dan panduan menikmati specialty coffee terbaik.
        </p>
    </div>
</section>

{{-- Main Content --}}
<section class="section" style="background-color: #FDFBF7;">
    <div class="container-site">

        {{-- Categories Pill Filter --}}
        @if ($categories->count() > 0)
        <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
            <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#1B4332] text-white shadow-sm">
                Semua Artikel
            </span>
            @foreach ($categories as $category)
            <span class="px-4 py-1.5 rounded-full text-xs font-medium bg-white text-gray-700 border border-gray-200/80 shadow-2xs">
                {{ $category }}
            </span>
            @endforeach
        </div>
        @endif

        {{-- Articles Grid --}}
        @if ($articles->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($articles as $article)
            <article class="card group flex flex-col h-full">
                {{-- Cover Image --}}
                <div class="aspect-[16/10] bg-stone-100 overflow-hidden relative">
                    @if ($article->featured_image_url)
                    <img src="{{ $article->featured_image_url }}"
                         alt="{{ $article->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         loading="lazy">
                    @else
                    <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #1B4332, #3E2723);">
                        <svg class="w-12 h-12 text-white/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    @endif

                    @if ($article->category)
                    <div class="absolute top-3 left-3">
                        <span class="badge bg-white/90 backdrop-blur-xs text-[#1B4332] border border-gray-100 font-semibold shadow-2xs">
                            {{ $article->category }}
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Body --}}
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 text-xs text-gray-600 mb-2.5">
                            <span>{{ $article->published_at ? $article->published_at->format('d M Y') : 'Baru' }}</span>
                            <span>&bull;</span>
                            <span>{{ $article->reading_time }} menit baca</span>
                        </div>

                        <h2 class="font-serif font-bold text-lg text-gray-900 group-hover:text-[#1B4332] transition-colors leading-snug mb-3">
                            <a href="{{ route('articles.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h2>

                        @if ($article->excerpt)
                        <p class="text-sm text-gray-700 leading-relaxed line-clamp-3 mb-4">
                            {{ $article->excerpt }}
                        </p>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] group-hover:text-[#c88b50] transition-colors">
                            Baca Selengkapnya
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($articles->hasPages())
        <div class="mt-12">
            {{ $articles->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-20">
            <div class="text-5xl mb-4">📖</div>
            <h2 class="font-serif text-2xl font-bold mb-2" style="color: #3E2723;">Cerita Segera Hadir</h2>
            <p class="text-gray-700 max-w-md mx-auto mb-6">Kami sedang menyusun dokumentasi perkebunan dan panduan penyeduhan kopi Gayo terbaik untuk Anda.</p>
            <a href="{{ route('products.index') }}" class="btn-primary">
                Lihat Katalog Kopi Kami
            </a>
        </div>
        @endif

    </div>
</section>

{{-- WhatsApp Inquiry Callout --}}
<section class="py-16 bg-white border-t border-gray-100">
    <div class="container-site text-center max-w-2xl">
        <h3 class="text-2xl font-serif font-bold text-gray-900 mb-3">Tertarik Mengenal Lebih Dekat Kopi Gayo?</h3>
        <p class="text-sm text-gray-600 leading-relaxed mb-6">
            Diskusikan kebutuhan biji kopi specialty, profil sangrai, atau kerja sama perkebunan langsung dengan tim SUKI GAYO.
        </p>
        <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener" class="btn-whatsapp inline-flex">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Tanya Tim SUKI GAYO via WhatsApp
        </a>
    </div>
</section>

@endsection
