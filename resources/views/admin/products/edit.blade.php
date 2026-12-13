@extends('layouts.admin')

@section('title', 'Edit Produk: ' . $product->name)
@section('page-title', 'Edit Produk')

@section('breadcrumb')
<span>/</span>
<a href="{{ route('admin.products.index') }}" class="hover:text-gray-700">Katalog Kopi</a>
<span>/</span>
<span class="text-gray-800 font-medium">Edit: {{ $product->name }}</span>
@endsection

@section('content')
<div class="max-w-4xl space-y-8">

    {{-- Main Edit Form --}}
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-gray-900 text-lg">Informasi Dasar Kopi</h3>
                    <p class="text-xs text-gray-500">Nama produk, slug URL, dan status publikasi di website</p>
                </div>
                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] hover:underline bg-emerald-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat Halaman Publik
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nama Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                           placeholder="Contoh: Gayo Pantan Musara Specialty"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('name')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Slug URL
                    </label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}"
                           placeholder="slug-kopi-gayo"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('slug')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Status Tayang <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" id="status" required
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                        <option value="published" {{ old('status', $product->status) === 'published' ? 'selected' : '' }}>Tayang Langsung (Published)</option>
                        <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>Simpan sebagai Draft</option>
                        <option value="archived" {{ old('status', $product->status) === 'archived' ? 'selected' : '' }}>Arsipkan</option>
                    </select>
                    @error('status')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="short_description" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Deskripsi Singkat (Ringkasan untuk Card & Meta)
                    </label>
                    <textarea name="short_description" id="short_description" rows="2"
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('short_description', $product->short_description) }}</textarea>
                    @error('short_description')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Deskripsi Lengkap & Cerita Produk
                    </label>
                    <textarea name="description" id="description" rows="6"
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Coffee Traceability & Terroir --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Spesifikasi & Traceability Gayo</h3>
                <p class="text-xs text-gray-500">Data akurat mengenai asal usul, varietas arabica, kebun, dan pemrosesan</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                <div>
                    <label for="origin" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Wilayah Asal (Origin)
                    </label>
                    <input type="text" name="origin" id="origin" value="{{ old('origin', $product->origin) }}"
                           placeholder="Bener Meriah, Aceh Tengah"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="elevation" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Ketinggian (Elevasi)
                    </label>
                    <input type="text" name="elevation" id="elevation" value="{{ old('elevation', $product->elevation) }}"
                           placeholder="1.450 - 1.600 mdpl"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="variety" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Varietas Arabica
                    </label>
                    <input type="text" name="variety" id="variety" value="{{ old('variety', $product->variety) }}"
                           placeholder="Ateng Super, Tim-Tim, Typica"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="processing" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Metode Proses
                    </label>
                    <input type="text" name="processing" id="processing" value="{{ old('processing', $product->processing) }}"
                           placeholder="Semi-Washed, Natural, Honey"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="sca_score" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Skor Cupping SCA
                    </label>
                    <input type="number" step="0.25" min="0" max="100" name="sca_score" id="sca_score" value="{{ old('sca_score', $product->sca_score) }}"
                           placeholder="86.50"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="lot_number" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nomor Lot / Batch
                    </label>
                    <input type="text" name="lot_number" id="lot_number" value="{{ old('lot_number', $product->lot_number) }}"
                           placeholder="LOT-GY-2024-01"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="farm" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nama Kebun / Perkebunan
                    </label>
                    <input type="text" name="farm" id="farm" value="{{ old('farm', $product->farm) }}"
                           placeholder="Kebun Pantan Musara"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="farmer" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Petani / Kelompok Tani
                    </label>
                    <input type="text" name="farmer" id="farmer" value="{{ old('farmer', $product->farmer) }}"
                           placeholder="Koperasi Petani Dataran Tinggi"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="harvest" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Masa Panen
                    </label>
                    <input type="text" name="harvest" id="harvest" value="{{ old('harvest', $product->harvest) }}"
                           placeholder="Oktober – Februari"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div class="sm:col-span-2 md:col-span-3">
                    <label for="flavor_notes" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Flavor Notes (Pisahkan dengan tanda koma)
                    </label>
                    <input type="text" name="flavor_notes" id="flavor_notes" value="{{ old('flavor_notes', $product->flavor_notes) }}"
                           placeholder="Brown Sugar, Floral Jasmine, Citrus, Stone Fruit, Dark Chocolate"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    <p class="text-xs text-gray-400 mt-1">Setiap note akan otomatis diuraikan menjadi badge pada kartu dan halaman produk.</p>
                </div>
            </div>
        </div>

        {{-- Add More Photos --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Tambah Foto Produk Tambahan</h3>
                <p class="text-xs text-gray-500">Unggah foto baru untuk ditambahkan ke galeri produk ini</p>
            </div>

            <div class="border-2 border-dashed border-gray-200 hover:border-[#1B4332] rounded-2xl p-6 text-center transition-colors">
                <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden"
                       onchange="document.getElementById('file-chosen-text').innerText = this.files.length + ' file dipilih'">
                <label for="images" class="cursor-pointer flex flex-col items-center justify-center">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#1B4332] flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-[#1B4332] hover:underline">Pilih foto tambahan</span>
                    <span id="file-chosen-text" class="text-xs font-semibold text-[#D4A373] mt-1">Belum ada file dipilih</span>
                </label>
            </div>
        </div>

        {{-- Submit Button --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn-primary px-8">
                Perbarui Informasi Produk
            </button>
        </div>

    </form>

    {{-- Current Photos Gallery Manager --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
        <div>
            <h3 class="font-serif font-bold text-gray-900 text-lg">Kelola Galeri Foto Saat Ini</h3>
            <p class="text-xs text-gray-500">Atur foto utama yang muncul di katalog atau hapus foto yang tidak diperlukan</p>
        </div>

        @if ($product->images->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach ($product->images as $image)
            <div class="relative group rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                <div class="aspect-square">
                    <img src="{{ $image->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>

                {{-- Primary Badge --}}
                @if ($image->is_primary)
                <div class="absolute top-2 left-2 bg-[#1B4332] text-white text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full shadow-sm">
                    Utama
                </div>
                @endif

                {{-- Action Overlay --}}
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-2 p-2">
                    @if (!$image->is_primary)
                    <form action="{{ route('admin.products.primary-image', $product) }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="image_id" value="{{ $image->id }}">
                        <button type="submit" class="w-full text-center text-xs py-1 px-2 rounded-lg bg-[#D4A373] text-white font-medium hover:bg-[#c88b50] transition">
                            Set Utama
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('admin.products.images.destroy', [$product, $image]) }}" method="POST"
                          onsubmit="return confirm('Hapus foto ini dari galeri?');" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full text-center text-xs py-1 px-2 rounded-lg bg-rose-600 text-white font-medium hover:bg-rose-700 transition">
                            Hapus Foto
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-400 text-xs">
            Belum ada foto yang diunggah untuk produk ini.
        </div>
        @endif
    </div>

</div>
@endsection
