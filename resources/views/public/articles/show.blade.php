@extends('layouts.public')

@section('title', $article->title . ' — ' . $globalSiteName)
@section('description', $article->excerpt ?? Str::limit(strip_tags($article->content), 150))

@section('og_title', $article->title)
@section('og_description', $article->excerpt ?? Str::limit(strip_tags($article->content), 150))
@if ($article->featured_image_url)
@section('og_image')
<meta property="og:image" content="{{ $article->featured_image_url }}">
@endsection
@endif

@section('content')

{{-- Breadcrumb --}}
<div style="background-color: #FDFBF7;" class="border-b border-gray-100">
    <div class="container-site py-4">
        <nav class="flex items-center gap-2 text-xs text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-gray-900 font-medium transition-colors">Beranda</a>
            <span class="text-gray-400">/</span>
            <a href="{{ route('articles.index') }}" class="hover:text-gray-900 font-medium transition-colors">Artikel &amp; Cerita</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-900 font-semibold truncate max-w-xs sm:max-w-md">{{ $article->title }}</span>
        </nav>
    </div>
</div>

{{-- Main Article --}}
<article class="py-12 lg:py-16" style="background-color: #FDFBF7;">
    <div class="container-site max-w-4xl">

        {{-- Article Header --}}
        <header class="mb-10 text-center">
            @if ($article->category)
            <span class="badge bg-[#1B4332]/10 text-[#1B4332] border border-[#1B4332]/20 font-semibold mb-4 px-3 py-1 text-xs">
                {{ $article->category }}
            </span>
            @endif

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-serif font-bold text-gray-900 leading-tight mb-6 max-w-3xl mx-auto">
                {{ $article->title }}
            </h1>

            <div class="flex items-center justify-center gap-4 text-xs text-gray-700">
                <span class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $article->published_at ? $article->published_at->format('d F Y') : 'Baru' }}
                </span>
                <span>&bull;</span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $article->reading_time }} menit membaca
                </span>
            </div>
        </header>

        {{-- Featured Hero Image --}}
        @if ($article->featured_image_url)
        <div class="aspect-[16/9] rounded-3xl overflow-hidden shadow-sm mb-12 bg-stone-100 border border-gray-100">
            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
        </div>
        @endif

        {{-- Excerpt Highlight --}}
        @if ($article->excerpt)
        <div class="p-6 rounded-2xl bg-white border border-amber-200/60 shadow-xs mb-10">
            <p class="text-base sm:text-lg font-serif italic text-gray-700 leading-relaxed">
                &ldquo;{{ $article->excerpt }}&rdquo;
            </p>
        </div>
        @endif

        {{-- Content Body --}}
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-100 shadow-sm">
            <div class="article-content">
                {!! nl2br(e($article->content)) !!}
            </div>

            {{-- Gallery of Supporting Images --}}
            @if ($article->images->count() > 0)
            <div class="mt-12 pt-8 border-t border-gray-100">
                <h3 class="font-serif font-bold text-xl text-gray-900 mb-4">Galeri Dokumentasi Cerita</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach ($article->images as $img)
                    <div class="aspect-square rounded-2xl overflow-hidden bg-stone-100 border border-gray-100">
                        <img src="{{ $img->url }}" alt="Dokumentasi Gayo" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Brand Signature & Contact CTA --}}
            <div class="mt-12 pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background-color: #1B4332;">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 8h1a4 4 0 010 8h-1"/>
                            <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-serif font-bold text-gray-900">{{ $globalSiteName }}</div>
                        <p class="text-xs text-gray-700">Kopi Specialty Asli Dataran Tinggi Gayo</p>
                    </div>
                </div>

                <a href="{{ $globalWhatsappUrl }}?text={{ urlencode('Halo SUKI GAYO, saya baru saja membaca artikel \"' . $article->title . '\" dan ingin bertanya lebih lanjut.') }}"
                   target="_blank" rel="noopener"
                   class="btn-whatsapp text-xs py-2.5 px-4">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Tanya Seputar Artikel Ini
                </a>
            </div>
        </div>

    </div>
</article>

{{-- Related Articles --}}
@if ($relatedArticles->count() > 0)
<section class="py-16 bg-white border-t border-gray-100">
    <div class="container-site">
        <h2 class="text-2xl font-serif font-bold text-gray-900 mb-8 text-center">Cerita Lainnya dari Gayo</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($relatedArticles as $related)
            <article class="card group flex flex-col h-full">
                <div class="aspect-[16/10] bg-stone-100 overflow-hidden">
                    @if ($related->featured_image_url)
                    <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                    <div class="w-full h-full" style="background: linear-gradient(135deg, #1B4332, #3E2723);"></div>
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-semibold text-[#D4A373] uppercase tracking-wider">{{ $related->category ?? 'Edukasi' }}</span>
                        <h3 class="font-serif font-bold text-base text-gray-900 group-hover:text-[#1B4332] transition-colors mt-1 mb-2">
                            <a href="{{ route('articles.show', $related->slug) }}">{{ $related->title }}</a>
                        </h3>
                    </div>
                    <span class="text-xs text-[#1B4332] font-semibold mt-3">Baca Cerita &rarr;</span>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
