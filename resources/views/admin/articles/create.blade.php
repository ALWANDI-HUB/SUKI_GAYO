@extends('layouts.admin')

@section('title', 'Tulis Artikel Baru')
@section('page-title', 'Tulis Artikel Baru')

@section('breadcrumb')
<span>/</span>
<a href="{{ route('admin.articles.index') }}" class="hover:text-gray-700">Artikel & Edukasi</a>
<span>/</span>
<span class="text-gray-800 font-medium">Tulis Artikel</span>
@endsection

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- Basic Information --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Detail Cerita & Artikel</h3>
                <p class="text-xs text-gray-500">Judul tulisan, kategori, status publikasi, dan ringkasan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Judul Artikel <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Mengapa Ketinggian 1.500 MDPL Dataran Gayo Menghasilkan Aroma Kopi yang Kaya?"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('title')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Slug URL (Opsional)
                    </label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                           placeholder="Otomatis digenerate dari judul"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('slug')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Kategori
                    </label>
                    <input type="text" name="category" id="category" value="{{ old('category', 'Edukasi Kopi') }}"
                           placeholder="Edukasi Kopi, Traceability, Cerita Petani, Panduan Seduh"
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
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Langsung Publikasikan (Published)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Simpan sebagai Draf</option>
                    </select>
                    @error('status')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tanggal Rilis
                    </label>
                    <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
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
                              placeholder="Ringkasan 1-2 kalimat untuk kartu artikel dan mesin pencari..."
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('excerpt') }}</textarea>
                    @error('excerpt')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="content" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Isi Konten Artikel <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="content" id="content" rows="12" required
                              placeholder="Tuliskan isi artikel Anda di sini..."
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition leading-relaxed">{{ old('content') }}</textarea>
                    @error('content')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Images --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-6">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Gambar Utama & Galeri Cerita</h3>
                <p class="text-xs text-gray-500">Unggah foto sampul dan foto dokumentasi pendukung</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Foto Sampul Utama (Featured Image)
                    </label>
                    <input type="file" name="featured_image" accept="image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#1B4332] hover:file:bg-emerald-100 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Format: JPG, PNG, WebP (Maks. 2MB)</p>
                    @error('featured_image')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Foto Galeri Tambahan (Multiple)
                    </label>
                    <input type="file" name="gallery[]" multiple accept="image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-[#D4A373] hover:file:bg-amber-100 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Dapat memilih lebih dari 1 foto untuk galeri artikel</p>
                    @error('gallery.*')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.articles.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary px-8">
                Terbitkan Artikel
            </button>
        </div>

    </form>
</div>
@endsection
