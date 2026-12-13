@extends('layouts.admin')

@section('title', 'Edit Sertifikasi: ' . $certification->name)
@section('page-title', 'Edit Sertifikasi')

@section('breadcrumb')
<span>/</span>
<a href="{{ route('admin.certifications.index') }}" class="hover:text-gray-700">Sertifikasi</a>
<span>/</span>
<span class="text-gray-800 font-medium">Edit: {{ $certification->name }}</span>
@endsection

@section('content')
<div class="max-w-3xl space-y-8">
    <form action="{{ route('admin.certifications.update', $certification) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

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
                    <input type="text" name="name" id="name" value="{{ old('name', $certification->name) }}" required
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('name')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="certificate_number" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nomor Registrasi / Lisensi
                    </label>
                    <input type="text" name="certificate_number" id="certificate_number" value="{{ old('certificate_number', $certification->certificate_number) }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="issuer" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Lembaga Penerbit / Auditor
                    </label>
                    <input type="text" name="issuer" id="issuer" value="{{ old('issuer', $certification->issuer) }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="issue_date" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tanggal Terbit
                    </label>
                    <input type="date" name="issue_date" id="issue_date"
                           value="{{ old('issue_date', $certification->issue_date ? $certification->issue_date->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="expiry_date" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tanggal Kedaluwarsa
                    </label>
                    <input type="date" name="expiry_date" id="expiry_date"
                           value="{{ old('expiry_date', $certification->expiry_date ? $certification->expiry_date->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Status Lisensi <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" id="status" required
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                        <option value="active" {{ old('status', $certification->status) === 'active' ? 'selected' : '' }}>Aktif & Sah</option>
                        <option value="pending" {{ old('status', $certification->status) === 'pending' ? 'selected' : '' }}>Dalam Proses Audit / Pending</option>
                        <option value="expired" {{ old('status', $certification->status) === 'expired' ? 'selected' : '' }}>Kedaluwarsa (Expired)</option>
                    </select>
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Urutan Tampil
                    </label>
                    <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $certification->sort_order) }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Keterangan Sertifikasi
                    </label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('description', $certification->description) }}</textarea>
                </div>

                <div class="md:col-span-2 pt-2">
                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', $certification->is_visible) ? 'checked' : '' }}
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
                <p class="text-xs text-gray-500">Perbarui logo sertifikasi dan salinan dokumen resmi</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-start">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Logo Sertifikasi
                    </label>

                    @if ($certification->logo_url)
                    <div class="w-20 h-20 rounded-xl bg-gray-50 border border-gray-200 p-2 flex items-center justify-center mb-3">
                        <img src="{{ $certification->logo_url }}" alt="{{ $certification->name }}" class="max-w-full max-h-full object-contain">
                    </div>
                    @endif

                    <input type="file" name="logo" accept="image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#1B4332] hover:file:bg-emerald-100 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Pilih file baru untuk mengganti logo</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                        Dokumen Bukti Resmi
                    </label>

                    @if ($certification->document_url)
                    <div class="mb-3">
                        <a href="{{ $certification->document_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:underline bg-blue-50 px-3 py-1.5 rounded-lg">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            Lihat Dokumen Saat Ini
                        </a>
                    </div>
                    @endif

                    <input type="file" name="document" accept=".pdf,image/*"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-800 hover:file:bg-stone-200 transition">
                    <p class="text-[11px] text-gray-400 mt-1">Pilih file baru untuk mengganti dokumen</p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.certifications.index') }}" class="btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn-primary px-8">
                Perbarui Sertifikasi
            </button>
        </div>

    </form>
</div>
@endsection
