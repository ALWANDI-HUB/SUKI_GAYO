@extends('layouts.admin')

@section('title', 'Sertifikasi Mutu')
@section('page-title', 'Sertifikasi Mutu')

@section('breadcrumb')
<span>/</span>
<span class="text-gray-800 font-medium">Sertifikasi</span>
@endsection

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Daftar Sertifikasi & Standar Mutu Kopi</h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola lisensi mutu, organik, fair trade, dan pengujian kualitas kopi Gayo</p>
        </div>
        <a href="{{ route('admin.certifications.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#1B4332] text-white hover:bg-[#153729] transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Sertifikasi
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50/80 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-6 font-semibold">Sertifikasi</th>
                        <th class="py-3.5 px-6 font-semibold">Lembaga Penerbit</th>
                        <th class="py-3.5 px-6 font-semibold">Masa Berlaku</th>
                        <th class="py-3.5 px-6 font-semibold">Status</th>
                        <th class="py-3.5 px-6 font-semibold">Tayang Publik</th>
                        <th class="py-3.5 px-6 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($certifications as $cert)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        {{-- Logo & Name --}}
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gray-50 overflow-hidden shrink-0 border border-gray-100 flex items-center justify-center p-1">
                                    @if ($cert->logo_url)
                                    <img src="{{ $cert->logo_url }}" alt="{{ $cert->name }}" class="max-w-full max-h-full object-contain">
                                    @else
                                    <div class="text-stone-400 text-sm">🏅</div>
                                    @endif
                                </div>
                                <div>
                                    <span class="font-semibold text-gray-900 block leading-tight">{{ $cert->name }}</span>
                                    <span class="text-xs text-gray-400 font-mono">No: {{ $cert->certificate_number ?? '—' }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- Issuer --}}
                        <td class="py-4 px-6 text-xs text-gray-700">
                            {{ $cert->issuer ?? '—' }}
                        </td>

                        {{-- Validity --}}
                        <td class="py-4 px-6 text-xs text-gray-500">
                            @if ($cert->issue_date)
                            <div>Terbit: {{ $cert->issue_date->format('d M Y') }}</div>
                            @endif
                            @if ($cert->expiry_date)
                            <div class="text-gray-400">Kedaluwarsa: {{ $cert->expiry_date->format('d M Y') }}</div>
                            @else
                            <div class="text-gray-400">Tanpa Batas Waktu</div>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="py-4 px-6">
                            @if ($cert->status === 'active')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                Aktif
                            </span>
                            @elseif ($cert->status === 'pending')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/60">
                                Proses
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/60">
                                Kedaluwarsa
                            </span>
                            @endif
                        </td>

                        {{-- Visibility --}}
                        <td class="py-4 px-6">
                            @if ($cert->is_visible)
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Ditampilkan
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span> Disembunyikan
                            </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                @if ($cert->document_url)
                                <a href="{{ $cert->document_url }}" target="_blank" class="p-2 text-gray-400 hover:text-blue-600 rounded-lg hover:bg-gray-100 transition-colors" title="Buka Dokumen Asli">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </a>
                                @endif
                                <a href="{{ route('admin.certifications.edit', $cert) }}" class="p-2 text-gray-400 hover:text-amber-700 rounded-lg hover:bg-gray-100 transition-colors" title="Edit Sertifikasi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.certifications.destroy', $cert) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus sertifikasi ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus Sertifikasi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-400">
                            <div class="text-4xl mb-3">🏅</div>
                            <p class="font-medium text-gray-600">Belum ada sertifikasi yang ditambahkan.</p>
                            <p class="text-xs text-gray-400 mt-1">Tampilkan standar mutu dan keaslian Gayo untuk membangun kepercayaan konsumen.</p>
                            <a href="{{ route('admin.certifications.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 mt-4 rounded-xl text-xs font-semibold bg-[#1B4332] text-white hover:bg-[#153729]">
                                Tambah Sertifikasi Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
