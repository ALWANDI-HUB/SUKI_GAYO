@extends('layouts.admin')

@section('title', 'Edit Artikel: ' . $article->title)
@section('page-title', 'Edit Artikel')

@section('breadcrumb')
<span>/</span>
<a href="{{ route('admin.articles.index') }}" class="hover:text-gray-700">Artikel & Edukasi</a>
<span>/</span>
<span class="text-gray-800 font-medium">Edit Artikel</span>
@endsection

@section('content')
<div class="max-w-4xl space-y-8">

    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Basic Details --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-gray-900 text-lg">Detail Cerita & Artikel</h3>
                    <p class="text-xs text-gray-500">Judul tulisan, kategori, status publikasi, dan ringkasan</p>
                </div>
                <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] hover:underline bg-emerald-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat di Web
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Judul Artikel <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" required
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('title')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Slug URL
                    </label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $article->slug) }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('slug')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Kategori
                    </label>
                    <input type="text" name="category" id="category" value="{{ old('category', $article->category) }}"
                           list="category-suggestions"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    <datalist id="category-suggestions">
                        <option value="Edukasi Kopi">
                        <option value="Traceability & Asal">
                        <option value="Cerita Petani Gayo">
                        <option value="Panduan Seduh & Brewing">
                        <option value="Keberlanjutan & Alam">
                    </datalist>
                    @error('category')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Status Publikasi <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" id="status" required
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                        <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>Tayang Langsung (Published)</option>
                        <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Simpan sebagai Draf</option>
                    </select>
                    @error('status')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tanggal Rilis
                    </label>
                    <input type="datetime-local" name="published_at" id="published_at"
                           value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('published_at')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="excerpt" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Ringkasan / Kutipan (Excerpt)
                    </label>
                    <textarea name="excerpt" id="excerpt" rows="2"
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('excerpt', $article->excerpt) }}</textarea>
                    @error('excerpt')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="content" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Isi Konten Artikel <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="content" id="content" rows="12" required
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition leading-relaxed">{{ old('content', $article->content) }}</textarea>
                    @error('content')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Featured Image & Gallery Upload --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-6">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Gambar Utama & Galeri Cerita</h3>
                <p class="text-xs text-gray-500">Perbarui foto sampul dan tambahkan foto baru ke galeri cerita</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Foto Sampul Utama
                    </label>

                    @if ($article->featured_image_url)
                    <div class="w-36 h-24 rounded-xl overflow-hidden mb-3 border border-gray-200">
                        <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                    </div>
                    @endif

                    <input type="file" name="featured_image" accept="image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#1B4332] hover:file:bg-emerald-100 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Pilih gambar baru jika ingin mengganti sampul</p>
                    @error('featured_image')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Tambah Foto Galeri Baru
                    </label>
                    <input type="file" name="gallery[]" multiple accept="image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-[#D4A373] hover:file:bg-amber-100 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Dapat memilih multiple foto tambahan</p>
                    @error('gallery.*')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.articles.index') }}" class="btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn-primary px-8">
                Perbarui Artikel
            </button>
        </div>

    </form>

    {{-- Current Gallery Management --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
        <div>
            <h3 class="font-serif font-bold text-gray-900 text-lg">Galeri Foto Cerita Saat Ini</h3>
            <p class="text-xs text-gray-500">Kelola foto pendukung dalam artikel</p>
        </div>

        @if ($article->images->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach ($article->images as $img)
            <div class="relative group rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                <div class="aspect-square">
                    <img src="{{ $img->url }}" alt="Galeri" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-2">
                    <form action="{{ route('admin.articles.images.destroy', [$article, $img]) }}" method="POST"
                          onsubmit="return confirm('Hapus gambar ini dari galeri?');" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full text-center text-xs py-1.5 px-2 rounded-lg bg-rose-600 text-white font-medium hover:bg-rose-700 transition">
                            Hapus Foto
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-400 text-xs">
            Belum ada foto galeri pendukung untuk artikel ini.
        </div>
        @endif
    </div>

</div>
@endsection
