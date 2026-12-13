@extends('layouts.public')

@section('title', 'Katalog Kopi — ' . $globalSiteName)
@section('description', 'Jelajahi koleksi kopi specialty Gayo kami — arabica premium dengan traceability penuh dari dataran tinggi Aceh.')

@section('content')

{{-- Page Header --}}
<section class="py-20" style="background-color: #1B4332;">
    <div class="container-site text-center">
        <span class="section-label" style="color: #D4A373;">Koleksi Kami</span>
        <h1 class="text-3xl lg:text-5xl font-display font-bold text-white mt-2 mb-4">
            Katalog Kopi
        </h1>
        <p class="text-green-100/80 max-w-xl mx-auto">
            Kopi specialty grade dari dataran tinggi Gayo, Aceh. Setiap produk dengan informasi lengkap dan traceability penuh.
        </p>
    </div>
</section>

{{-- Products Grid --}}
<section class="section" style="background-color: #FDFBF7;">
    <div class="container-site">
        @if ($products->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($products as $product)
            <article class="card group">
                {{-- Image --}}
                <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
                    @if ($product->primary_image_url)
                    <img src="{{ $product->primary_image_url }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         loading="lazy">
                    @else
                    <div class="w-full h-full flex items-center justify-center"
                         style="background: linear-gradient(135deg, #1B4332, #3E2723);">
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

                    <h2 class="font-display font-bold text-lg mb-2" style="color: #3E2723;">
                        {{ $product->name }}
                    </h2>

                    @if ($product->short_description)
                    <p class="text-sm text-gray-600 leading-relaxed mb-3 line-clamp-2">
                        {{ $product->short_description }}
                    </p>
                    @endif

                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-700 mb-5">
                        @if ($product->origin)
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            {{ $product->origin }}
                        </span>
                        @endif
                        @if ($product->elevation)
                        <span>⛰ {{ $product->elevation }}</span>
                        @endif
                        @if ($product->sca_score)
                        <span>★ SCA {{ $product->sca_score }}</span>
                        @endif
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('products.show', $product->slug) }}"
                           class="btn-primary flex-1 justify-center text-sm py-2.5">
                            Lihat Detail
                        </a>
                        <a href="{{ $globalWhatsappUrl }}?text={{ urlencode('Halo SUKI GAYO, saya tertarik dengan produk ' . $product->name . '. Mohon informasi lebih lanjut.') }}"
                           target="_blank" rel="noopener"
                           class="btn-whatsapp px-3 py-2.5 text-sm"
                           title="Hubungi via WhatsApp">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($products->hasPages())
        <div class="mt-10">
            {{ $products->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-20">
            <div class="text-5xl mb-4">☕</div>
            <h2 class="font-display text-2xl font-bold mb-3" style="color: #3E2723;">Katalog Segera Hadir</h2>
            <p class="text-gray-500 mb-6">Kami sedang mempersiapkan koleksi kopi terbaik untuk Anda.</p>
            <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener" class="btn-whatsapp">
                Hubungi Kami untuk Informasi
            </a>
        </div>
        @endif
    </div>
</section>

@endsection
