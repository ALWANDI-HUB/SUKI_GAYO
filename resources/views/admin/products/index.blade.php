@extends('layouts.admin')

@section('title', 'Katalog Kopi')
@section('page-title', 'Katalog Kopi')

@section('breadcrumb')
<span>/</span>
<span class="text-gray-800 font-medium">Katalog Kopi</span>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Header Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Daftar Produk Kopi Specialty</h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola seluruh varian kopi Gayo yang ditampilkan pada katalog publik</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#1B4332] text-white hover:bg-[#153729] transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Produk Baru
        </a>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50/80 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-6 font-semibold">Produk</th>
                        <th class="py-3.5 px-6 font-semibold">Varietas & Proses</th>
                        <th class="py-3.5 px-6 font-semibold">Asal & Elevasi</th>
                        <th class="py-3.5 px-6 font-semibold">Skor SCA</th>
                        <th class="py-3.5 px-6 font-semibold">Status</th>
                        <th class="py-3.5 px-6 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $product)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        {{-- Product & Image --}}
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gray-100 overflow-hidden shrink-0 border border-gray-100">
                                    @if ($product->primary_image_url)
                                    <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center text-stone-400 bg-stone-100 text-sm">☕</div>
                                    @endif
                                </div>
                                <div>
                                    <span class="font-semibold text-gray-900 block leading-tight">{{ $product->name }}</span>
                                    <span class="text-xs text-gray-600 font-mono">/products/{{ $product->slug }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- Variety & Processing --}}
                        <td class="py-4 px-6 text-xs">
                            <div class="font-medium text-gray-800">{{ $product->variety ?? '—' }}</div>
                            <div class="text-gray-600 mt-0.5">{{ $product->processing ?? '—' }}</div>
                        </td>

                        {{-- Origin & Elevation --}}
                        <td class="py-4 px-6 text-xs">
                            <div class="text-gray-800">{{ $product->origin ?? 'Gayo Highlands' }}</div>
                            <div class="text-gray-600 mt-0.5">{{ $product->elevation ?? '—' }}</div>
                        </td>

                        {{-- SCA Score --}}
                        <td class="py-4 px-6 text-xs">
                            @if ($product->sca_score)
                            <span class="inline-flex items-center gap-1 font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200/50">
                                ★ {{ number_format($product->sca_score, 2) }}
                            </span>
                            @else
                            <span class="text-gray-400">—</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="py-4 px-6">
                            @if ($product->status === 'published')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                Tayang
                            </span>
                            @elseif ($product->status === 'draft')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/60">
                                Draft
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200/60">
                                Diarsipkan
                            </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="p-2 text-gray-400 hover:text-emerald-700 rounded-lg hover:bg-gray-100 transition-colors" title="Lihat di Web">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="p-2 text-gray-400 hover:text-amber-700 rounded-lg hover:bg-gray-100 transition-colors" title="Edit Produk">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-400">
                            <div class="text-4xl mb-3">☕</div>
                            <p class="font-medium text-gray-600">Belum ada produk kopi yang ditambahkan.</p>
                            <p class="text-xs text-gray-400 mt-1">Mulai tampilkan kopi specialty Anda sekarang.</p>
                            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 mt-4 rounded-xl text-xs font-semibold bg-[#1B4332] text-white hover:bg-[#153729]">
                                Tambah Produk Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
        <div class="p-4 border-t border-gray-100 bg-gray-50/40">
            {{ $products->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
