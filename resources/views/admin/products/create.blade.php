@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')
@section('page-title', 'Tambah Produk Baru')

@section('breadcrumb')
<span>/</span>
<a href="{{ route('admin.products.index') }}" class="hover:text-gray-700">Katalog Kopi</a>
<span>/</span>
<span class="text-gray-800 font-medium">Tambah Produk</span>
@endsection

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- Basic Information --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Informasi Dasar Kopi</h3>
                <p class="text-xs text-gray-500">Nama produk, slug URL, dan status publikasi di website</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nama Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Gayo Pantan Musara Specialty"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('name')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Slug URL (Opsional)
                    </label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                           placeholder="Otomatis digenerate dari nama jika kosong"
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
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Tayang Langsung (Published)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Simpan sebagai Draft</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Arsipkan</option>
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
                              placeholder="Deskripsi singkat yang menggugah selera tentang aroma dan rasa kopi ini..."
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('short_description') }}</textarea>
                    @error('short_description')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Deskripsi Lengkap & Cerita Produk
                    </label>
                    <textarea name="description" id="description" rows="6"
                              placeholder="Cerita mendalam mengenai kebun, profil sangrai yang disarankan, dan panduan penyeduhan..."
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('description') }}</textarea>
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
                    <input type="text" name="origin" id="origin" value="{{ old('origin', 'Bener Meriah, Gayo') }}"
                           placeholder="Bener Meriah, Aceh Tengah"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="elevation" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Ketinggian (Elevasi)
                    </label>
                    <input type="text" name="elevation" id="elevation" value="{{ old('elevation') }}"
                           placeholder="Contoh: 1.450 - 1.600 mdpl"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="variety" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Varietas Arabica
                    </label>
                    <input type="text" name="variety" id="variety" value="{{ old('variety') }}"
                           placeholder="Ateng Super, Tim-Tim, Typica"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="processing" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Metode Proses
                    </label>
                    <input type="text" name="processing" id="processing" value="{{ old('processing') }}"
                           placeholder="Semi-Washed / Wet Hulled, Natural, Honey"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="sca_score" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Skor Cupping SCA
                    </label>
                    <input type="number" step="0.25" min="0" max="100" name="sca_score" id="sca_score" value="{{ old('sca_score') }}"
                           placeholder="86.50"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="lot_number" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nomor Lot / Batch
                    </label>
                    <input type="text" name="lot_number" id="lot_number" value="{{ old('lot_number') }}"
                           placeholder="LOT-GY-2024-01"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="farm" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nama Kebun / Perkebunan
                    </label>
                    <input type="text" name="farm" id="farm" value="{{ old('farm') }}"
                           placeholder="Kebun Pantan Musara"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="farmer" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Petani / Kelompok Tani
                    </label>
                    <input type="text" name="farmer" id="farmer" value="{{ old('farmer') }}"
                           placeholder="Koperasi Petani Dataran Tinggi"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="harvest" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Masa Panen
                    </label>
                    <input type="text" name="harvest" id="harvest" value="{{ old('harvest') }}"
                           placeholder="Oktober – Februari"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div class="sm:col-span-2 md:col-span-3">
                    <label for="flavor_notes" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Flavor Notes (Pisahkan dengan tanda koma)
                    </label>
                    <input type="text" name="flavor_notes" id="flavor_notes" value="{{ old('flavor_notes') }}"
                           placeholder="Brown Sugar, Floral Jasmine, Citrus, Stone Fruit, Dark Chocolate"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    <p class="text-xs text-gray-400 mt-1">Contoh: Brown Sugar, Peach, Jasmine. Setiap note akan otomatis dijadikan pill badge di web.</p>
                </div>
            </div>
        </div>

        {{-- Photos Upload --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Foto Produk (Multi-upload)</h3>
                <p class="text-xs text-gray-500">Unggah foto biji kopi, green bean, proses sangrai, atau kemasan (Maks. 2MB per gambar)</p>
            </div>

            <div class="border-2 border-dashed border-gray-200 hover:border-[#1B4332] rounded-2xl p-8 text-center transition-colors">
                <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden"
                       onchange="document.getElementById('file-chosen-text').innerText = this.files.length + ' file dipilih'">
                <label for="images" class="cursor-pointer flex flex-col items-center justify-center">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#1B4332] flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-sm font-semibold text-[#1B4332] hover:underline">Pilih file foto dari perangkat</span>
                    <span class="text-xs text-gray-400 mt-1">Dapat memilih lebih dari 1 file foto sekaligus (JPG, PNG, WebP)</span>
                    <span id="file-chosen-text" class="text-xs font-semibold text-[#D4A373] mt-2">Belum ada file dipilih</span>
                </label>
            </div>
        </div>

        {{-- Submit Actions --}}
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary px-8">
                Simpan Produk
            </button>
        </div>

    </form>
</div>
@endsection
