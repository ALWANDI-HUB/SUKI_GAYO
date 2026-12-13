@extends('layouts.public')

@section('title', $product->name . ' — ' . $globalSiteName)
@section('description', $product->short_description ?? 'Kopi specialty ' . $product->name . ' dari SUKI GAYO — asal Gayo, Aceh.')

@section('content')

{{-- Breadcrumb --}}
<div style="background-color: #FDFBF7;" class="border-b border-gray-100">
    <div class="container-site py-3">
        <nav class="flex items-center gap-2 text-xs text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-gray-900 font-medium">Beranda</a>
            <span class="text-gray-400">/</span>
            <a href="{{ route('products.index') }}" class="hover:text-gray-900 font-medium">Katalog</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-900 font-semibold">{{ $product->name }}</span>
        </nav>
    </div>
</div>

{{-- Product Detail --}}
<section class="section" style="background-color: #FDFBF7;">
    <div class="container-site">
        <div class="grid lg:grid-cols-2 gap-12 items-start">

            {{-- Image Gallery --}}
            <div x-data="{ activeImg: '{{ $product->primary_image_url ?? '' }}' }">
                {{-- Main image --}}
                <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden mb-3">
                    @if ($product->images->count() > 0)
                    <img :src="activeImg || '{{ $product->primary_image_url }}'"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center"
                         style="background: linear-gradient(135deg, #1B4332, #3E2723);">
                        <svg class="w-20 h-20 text-white/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                            <path d="M17 8h1a4 4 0 010 8h-1"/>
                            <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                        </svg>
                    </div>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if ($product->images->count() > 1)
                <div class="flex gap-2 overflow-x-auto pb-1">
                    @foreach ($product->images as $img)
                    <button @click="activeImg = '{{ $img->url }}'"
                            class="w-16 h-16 rounded-lg overflow-hidden shrink-0 border-2 transition-all"
                            :class="activeImg === '{{ $img->url }}' ? 'border-forest-600' : 'border-transparent hover:border-gray-300'"
                            style="border-color: activeImg === '{{ $img->url }}' ? '#1B4332' : ''">
                        <img src="{{ $img->url }}" alt="{{ $img->alt ?? $product->name }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div>
                {{-- Badges --}}
                <div class="flex flex-wrap gap-2 mb-4">
                    @if ($product->variety)
                    <span class="badge badge-green">{{ $product->variety }}</span>
                    @endif
                    @if ($product->processing)
                    <span class="badge badge-gold">{{ $product->processing }}</span>
                    @endif
                    @if ($product->lot_number)
                    <span class="badge badge-brown">Lot {{ $product->lot_number }}</span>
                    @endif
                </div>

                <h1 class="font-display font-bold text-3xl lg:text-4xl mb-2" style="color: #3E2723;">
                    {{ $product->name }}
                </h1>

                @if ($product->sca_score)
                <div class="flex items-center gap-2 mb-4">
                    <div class="flex gap-1">
                        @for ($i = 0; $i < 5; $i++)
                        <svg class="w-4 h-4" fill="{{ $i < floor($product->sca_score / 20) ? '#D4A373' : '#e5e7eb' }}" viewBox="0 0 24 24">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                        @endfor
                    </div>
                    <span class="text-sm font-semibold" style="color: #D4A373;">SCA Score {{ $product->sca_score }}</span>
                </div>
                @endif

                @if ($product->short_description)
                <p class="text-gray-600 leading-relaxed mb-6 text-base">
                    {{ $product->short_description }}
                </p>
                @endif

                {{-- Traceability Table --}}
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden mb-6">
                    <div class="px-4 py-3 border-b border-gray-100" style="background-color: #F7F3EC;">
                        <h3 class="text-xs font-bold uppercase tracking-wider" style="color: #1B4332;">
                            Informasi Produk
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @foreach ([
                            ['label' => 'Origin', 'value' => $product->origin],
                            ['label' => 'Farm', 'value' => $product->farm],
                            ['label' => 'Petani', 'value' => $product->farmer],
                            ['label' => 'Elevasi', 'value' => $product->elevation],
                            ['label' => 'Processing', 'value' => $product->processing],
                            ['label' => 'Panen', 'value' => $product->harvest],
                            ['label' => 'Lot Number', 'value' => $product->lot_number],
                        ] as $row)
                        @if ($row['value'])
                        <div class="flex px-4 py-3">
                            <div class="w-32 text-xs font-semibold text-gray-700 shrink-0">{{ $row['label'] }}</div>
                            <div class="text-sm text-gray-900 font-medium">{{ $row['value'] }}</div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>

                {{-- Flavor Notes --}}
                @if ($product->flavor_notes)
                <div class="mb-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider mb-3" style="color: #1B4332;">
                        Flavor Notes
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach (explode(',', $product->flavor_notes) as $note)
                        <span class="badge badge-gold text-sm">{{ trim($note) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- CTAs --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ $globalWhatsappUrl }}?text={{ urlencode('Halo SUKI GAYO, saya tertarik dengan produk ' . $product->name . '. Saya ingin mendapatkan informasi lebih lanjut.') }}"
                       target="_blank" rel="noopener"
                       class="btn-whatsapp flex-1 justify-center text-base py-3.5">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Diskusikan Produk Ini
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-secondary justify-center py-3.5">
                        Lihat Katalog Lain
                    </a>
                </div>
            </div>
        </div>

        {{-- Full Description --}}
        @if ($product->description)
        <div class="mt-14 pt-10 border-t border-gray-200">
            <h2 class="font-display font-bold text-2xl mb-6" style="color: #3E2723;">Deskripsi Produk</h2>
            <div class="article-content max-w-3xl">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
        @endif

        {{-- Related Products --}}
        @if ($relatedProducts->count() > 0)
        <div class="mt-16 pt-10 border-t border-gray-200">
            <h2 class="font-display font-bold text-2xl mb-8" style="color: #3E2723;">Produk Lainnya</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($relatedProducts as $related)
                <a href="{{ route('products.show', $related->slug) }}"
                   class="card group block">
                    <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                        @if ($related->primary_image_url)
                        <img src="{{ $related->primary_image_url }}"
                             alt="{{ $related->name }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                             loading="lazy">
                        @else
                        <div class="w-full h-full" style="background: linear-gradient(135deg, #1B4332, #3E2723);"></div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-display font-bold" style="color: #3E2723;">{{ $related->name }}</h3>
                        @if ($related->origin)
                        <p class="text-xs text-gray-700 mt-1">{{ $related->origin }}</p>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
