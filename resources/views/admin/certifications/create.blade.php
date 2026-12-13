@extends('layouts.admin')

@section('title', 'Tambah Sertifikasi')
@section('page-title', 'Tambah Sertifikasi')

@section('breadcrumb')
<span>/</span>
<a href="{{ route('admin.certifications.index') }}" class="hover:text-gray-700">Sertifikasi</a>
<span>/</span>
<span class="text-gray-800 font-medium">Tambah Sertifikasi</span>
@endsection

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.certifications.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Detail Dokumen Sertifikasi</h3>
                <p class="text-xs text-gray-500">Nama sertifikasi, lembaga audit, dan masa berlaku lisensi</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nama Sertifikasi / Lisensi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Sertifikasi Indikasi Geografis Kopi Arabika Gayo (GI)"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('name')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="certificate_number" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nomor Registrasi / Lisensi
                    </label>
                    <input type="text" name="certificate_number" id="certificate_number" value="{{ old('certificate_number') }}"
                           placeholder="ID-GI-00123 / SCA-2024-GY"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="issuer" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Lembaga Penerbit / Auditor
                    </label>
                    <input type="text" name="issuer" id="issuer" value="{{ old('issuer') }}"
                           placeholder="Masyarakat Perlindungan Kopi Gayo (MPKG) / SCA / Kemenkumham"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="issue_date" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tanggal Terbit
                    </label>
                    <input type="date" name="issue_date" id="issue_date" value="{{ old('issue_date') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="expiry_date" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tanggal Kedaluwarsa (Kosongkan jika seumur hidup)
                    </label>
                    <input type="date" name="expiry_date" id="expiry_date" value="{{ old('expiry_date') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Status Lisensi <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" id="status" required
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif & Sah</option>
                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Dalam Proses Audit / Pending</option>
                        <option value="expired" {{ old('status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa (Expired)</option>
                    </select>
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Urutan Tampil
                    </label>
                    <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Keterangan Sertifikasi
                    </label>
                    <textarea name="description" id="description" rows="3"
                              placeholder="Penjelasan mengenai ruang lingkup sertifikasi, standar kualitas yang diaudit, dan manfaat bagi penjaminan mutu..."
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('description') }}</textarea>
                </div>

                <div class="md:col-span-2 pt-2">
                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', true) ? 'checked' : '' }}
                               class="rounded text-[#1B4332] focus:ring-[#1B4332] w-4 h-4">
                        <span class="text-sm font-medium text-gray-800">Tampilkan sertifikasi ini pada halaman "Tentang Kami" (About)</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Upload Files --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Logo & Berkas Sertifikat</h3>
                <p class="text-xs text-gray-500">Unggah logo sertifikasi dan salinan dokumen resmi</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Logo Sertifikasi (SVG, PNG, WebP)
                    </label>
                    <input type="file" name="logo" accept="image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#1B4332] hover:file:bg-emerald-100 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Maks. 1MB</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Dokumen Bukti Resmi (PDF / Gambar)
                    </label>
                    <input type="file" name="document" accept=".pdf,image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-800 hover:file:bg-stone-200 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Maks. 5MB</p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.certifications.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary px-8">
                Simpan Sertifikasi
            </button>
        </div>

    </form>
</div>
@endsection
