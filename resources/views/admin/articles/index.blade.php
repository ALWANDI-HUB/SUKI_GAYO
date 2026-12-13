@extends('layouts.admin')

@section('title', 'Artikel & Edukasi')
@section('page-title', 'Artikel & Edukasi')

@section('breadcrumb')
<span>/</span>
<span class="text-gray-800 font-medium">Artikel & Edukasi</span>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Daftar Artikel, Cerita & Edukasi Kopi</h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola konten storytelling kopi Gayo, traceability, dan panduan seduh</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#1B4332] text-white hover:bg-[#153729] transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tulis Artikel Baru
        </a>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50/80 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-6 font-semibold">Artikel</th>
                        <th class="py-3.5 px-6 font-semibold">Kategori</th>
                        <th class="py-3.5 px-6 font-semibold">Waktu Baca</th>
                        <th class="py-3.5 px-6 font-semibold">Status</th>
                        <th class="py-3.5 px-6 font-semibold">Tanggal Rilis</th>
                        <th class="py-3.5 px-6 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($articles as $article)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        {{-- Cover & Title --}}
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-11 rounded-xl bg-gray-100 overflow-hidden shrink-0 border border-gray-100">
                                    @if ($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center text-stone-400 bg-stone-100 text-sm">📰</div>
                                    @endif
                                </div>
                                <div class="max-w-xs sm:max-w-md">
                                    <span class="font-semibold text-gray-900 block leading-tight truncate">{{ $article->title }}</span>
                                    <span class="text-xs text-gray-600 font-mono">/articles/{{ $article->slug }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- Category --}}
                        <td class="py-4 px-6 text-xs">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md font-medium bg-stone-100 text-stone-700">
                                {{ $article->category ?? 'Umum' }}
                            </span>
                        </td>

                        {{-- Reading Time --}}
                        <td class="py-4 px-6 text-xs text-gray-700">
                            {{ $article->reading_time }} menit
                        </td>

                        {{-- Status --}}
                        <td class="py-4 px-6">
                            @if ($article->status === 'published')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                Tayang
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/60">
                                Draft
                            </span>
                            @endif
                        </td>

                        {{-- Published Date --}}
                        <td class="py-4 px-6 text-xs text-gray-700">
                            {{ $article->published_at ? $article->published_at->format('d M Y') : '—' }}
                        </td>

                        {{-- Actions --}}
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="p-2 text-gray-400 hover:text-emerald-700 rounded-lg hover:bg-gray-100 transition-colors" title="Lihat di Web">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('admin.articles.edit', $article) }}" class="p-2 text-gray-400 hover:text-amber-700 rounded-lg hover:bg-gray-100 transition-colors" title="Edit Artikel">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus Artikel">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-400">
                            <div class="text-4xl mb-3">📰</div>
                            <p class="font-medium text-gray-600">Belum ada artikel yang ditulis.</p>
                            <p class="text-xs text-gray-600 mt-1">Bagikan cerita perkebunan Gayo dan panduan menyeduh specialty coffee.</p>
                            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 mt-4 rounded-xl text-xs font-semibold bg-[#1B4332] text-white hover:bg-[#153729]">
                                Tulis Artikel Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
        <div class="p-4 border-t border-gray-100 bg-gray-50/40">
            {{ $articles->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
