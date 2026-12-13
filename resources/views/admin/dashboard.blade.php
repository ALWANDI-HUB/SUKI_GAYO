@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Overview Dashboard')

@section('content')
<div class="space-y-8">

    {{-- Welcome Banner --}}
    <div class="rounded-2xl p-6 sm:p-8 text-white relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #1B4332 0%, #20503a 60%, #3E2723 100%);">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-amber-200 backdrop-blur-sm mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                SUKI GAYO CMS Control Panel
            </span>
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-white mb-2">Selamat Datang, {{ auth()->user()->name }}!</h2>
            <p class="text-green-100/80 text-sm leading-relaxed mb-6">
                Kelola katalog kopi specialty Gayo, artikel edukasi & traceability, sertifikasi mutu, serta integrasi kontak WhatsApp secara langsung.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#D4A373] text-white hover:bg-[#c88b50] transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Produk
                </a>
                <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Tulis Cerita
                </a>
                <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Pratinjau Website
                </a>
            </div>
        </div>
        <div class="absolute -right-8 -bottom-8 opacity-10 text-white pointer-events-none hidden lg:block">
            <svg class="w-64 h-64" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 8h1a4 4 0 010 8h-1"/>
                <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
            </svg>
        </div>
    </div>

    {{-- Metrics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        {{-- Card 1: Products --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Katalog Produk</p>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-3xl font-serif font-bold text-gray-900">{{ $stats['total_products'] }}</span>
                    <span class="text-xs text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full font-medium">
                        {{ $stats['published_products'] }} tayang
                    </span>
                </div>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1B4332] hover:text-[#276346] mt-3 group">
                    Kelola Katalog &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-emerald-50 text-[#1B4332]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Card 2: Articles --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Artikel & Edukasi</p>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-3xl font-serif font-bold text-gray-900">{{ $stats['total_articles'] }}</span>
                    <span class="text-xs text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full font-medium">
                        {{ $stats['published_articles'] }} dipublikasi
                    </span>
                </div>
                <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1B4332] hover:text-[#276346] mt-3 group">
                    Kelola Artikel &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-amber-50 text-[#D4A373]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        </div>

        {{-- Card 3: Certifications --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Sertifikasi Mutu</p>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-3xl font-serif font-bold text-gray-900">{{ $stats['total_certs'] }}</span>
                    <span class="text-xs text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full font-medium">
                        {{ $stats['active_certs'] }} aktif
                    </span>
                </div>
                <a href="{{ route('admin.certifications.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1B4332] hover:text-[#276346] mt-3 group">
                    Kelola Sertifikasi &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-stone-100 text-stone-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Recent Tables Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Recent Products --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-5 sm:px-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-gray-900 text-lg">Produk Terbaru</h3>
                    <p class="text-xs text-gray-500">5 produk yang terakhir ditambahkan/diupdate</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-[#1B4332] hover:underline">
                    Semua Produk
                </a>
            </div>

            <div class="divide-y divide-gray-50">
                @forelse ($recentProducts as $product)
                <div class="p-4 sm:px-6 flex items-center justify-between hover:bg-gray-50/70 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-gray-100 overflow-hidden shrink-0 border border-gray-100">
                            @if ($product->primary_image_url)
                            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-stone-100 text-xs">☕</div>
                            @endif
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 leading-tight">{{ $product->name }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $product->variety ?? 'Specialty Blend' }} &bull; {{ $product->origin ?? 'Gayo Highland' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($product->status === 'published')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">Tayang</span>
                        @elseif ($product->status === 'draft')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">Draft</span>
                        @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Arsip</span>
                        @endif
                        <a href="{{ route('admin.products.edit', $product) }}" class="p-1.5 text-gray-400 hover:text-gray-700 rounded-lg hover:bg-gray-100" title="Edit Produk">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-sm text-gray-400">
                    Belum ada produk kopi terdaftar.
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Articles --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-5 sm:px-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-gray-900 text-lg">Artikel & Edukasi Terbaru</h3>
                    <p class="text-xs text-gray-500">5 artikel/cerita kopi terakhir</p>
                </div>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-[#1B4332] hover:underline">
                    Semua Artikel
                </a>
            </div>

            <div class="divide-y divide-gray-50">
                @forelse ($recentArticles as $article)
                <div class="p-4 sm:px-6 flex items-center justify-between hover:bg-gray-50/70 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-gray-100 overflow-hidden shrink-0 border border-gray-100">
                            @if ($article->featured_image_url)
                            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-stone-100 text-xs">📰</div>
                            @endif
                        </div>
                        <div class="max-w-[200px] sm:max-w-xs truncate">
                            <h4 class="text-sm font-semibold text-gray-900 leading-tight truncate">{{ $article->title }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $article->category ?? 'Edukasi' }} &bull; {{ $article->reading_time }} mnt baca</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($article->status === 'published')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">Tayang</span>
                        @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">Draft</span>
                        @endif
                        <a href="{{ route('admin.articles.edit', $article) }}" class="p-1.5 text-gray-400 hover:text-gray-700 rounded-lg hover:bg-gray-100" title="Edit Artikel">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-sm text-gray-400">
                    Belum ada artikel yang dibuat.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- System & WhatsApp Status Card --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-gray-900">Saluran WhatsApp Official</h4>
                <p class="text-xs text-gray-500 mt-0.5">Nomor aktif: <span class="font-mono font-medium text-gray-800">+{{ $globalWhatsappNumber }}</span></p>
            </div>
        </div>
        <a href="{{ route('admin.settings.index') }}" class="btn-secondary text-xs px-4 py-2">
            Perbarui Pengaturan & WhatsApp
        </a>
    </div>

</div>
@endsection
