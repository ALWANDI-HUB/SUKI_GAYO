@extends('layouts.admin')

@section('title', 'Pengaturan Website & WhatsApp')
@section('page-title', 'Pengaturan Website')

@section('breadcrumb')
<span>/</span>
<span class="text-gray-800 font-medium">Pengaturan</span>
@endsection

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- WhatsApp Integration --}}
        <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm space-y-5 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-full -mr-10 -mt-10 pointer-events-none"></div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif font-bold text-gray-900 text-lg">Integrasi WhatsApp Official (Primary CTA)</h3>
                    <p class="text-xs text-gray-500">Semua tombol pemesanan dan pertanyaan di website akan diarahkan ke nomor ini</p>
                </div>
            </div>

            <div>
                <label for="whatsapp_number" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                    Nomor WhatsApp (Gunakan Format Internasional tanpa + atau spasi) <span class="text-rose-500">*</span>
                </label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 font-mono text-sm">
                        +
                    </div>
                    <input type="text" name="whatsapp_number" id="whatsapp_number" required
                           value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '6281234567890') }}"
                           placeholder="6281234567890"
                           class="w-full pl-8 rounded-xl border-gray-200 text-sm font-mono focus:border-emerald-600 focus:ring-emerald-600 transition">
                </div>
                <p class="text-[11px] text-gray-400 mt-1">Gunakan kode negara (62 untuk Indonesia). Contoh: 6281234567890.</p>
                @error('whatsapp_number')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Site Branding & Metadata --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Identitas & Profil Website</h3>
                <p class="text-xs text-gray-500">Nama brand, slogan resmi, dan deskripsi mesin pencari</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="site_name" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Nama Brand / Website <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="site_name" id="site_name" required
                           value="{{ old('site_name', $settings['site_name'] ?? 'SUKI GAYO') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    @error('site_name')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="site_tagline" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tagline Brand
                    </label>
                    <input type="text" name="site_tagline" id="site_tagline"
                           value="{{ old('site_tagline', $settings['site_tagline'] ?? 'Authentic Specialty Coffee from Gayo Highlands, Aceh') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div class="md:col-span-2">
                    <label for="site_description" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Deskripsi Singkat (SEO Meta Description)
                    </label>
                    <textarea name="site_description" id="site_description" rows="3"
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">{{ old('site_description', $settings['site_description'] ?? 'SUKI GAYO menghadirkan kopi specialty grade terbaik dari dataran tinggi Gayo, Aceh. Traceability penuh dari petani hingga cangkir.') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Contact & Socials --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <div>
                <h3 class="font-serif font-bold text-gray-900 text-lg">Kontak Resmi & Media Sosial</h3>
                <p class="text-xs text-gray-500">Alamat operasional, email kantor, dan tautan sosial media</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="contact_email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Email Resmi
                    </label>
                    <input type="email" name="contact_email" id="contact_email"
                           value="{{ old('contact_email', $settings['contact_email'] ?? 'hello@sukigayo.com') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="contact_address" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Alamat Kebun / Kantor
                    </label>
                    <input type="text" name="contact_address" id="contact_address"
                           value="{{ old('contact_address', $settings['contact_address'] ?? 'Dataran Tinggi Gayo, Takengon, Aceh Tengah, Indonesia') }}"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="instagram" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tautan Instagram (URL)
                    </label>
                    <input type="url" name="instagram" id="instagram"
                           value="{{ old('instagram', $settings['instagram'] ?? 'https://instagram.com/sukigayo') }}"
                           placeholder="https://instagram.com/sukigayo"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div>
                    <label for="facebook" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tautan Facebook (URL)
                    </label>
                    <input type="url" name="facebook" id="facebook"
                           value="{{ old('facebook', $settings['facebook'] ?? '') }}"
                           placeholder="https://facebook.com/sukigayo"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>

                <div class="md:col-span-2">
                    <label for="youtube" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Tautan YouTube (URL)
                    </label>
                    <input type="url" name="youtube" id="youtube"
                           value="{{ old('youtube', $settings['youtube'] ?? '') }}"
                           placeholder="https://youtube.com/@sukigayo"
                           class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="btn-primary px-8">
                Simpan Semua Pengaturan
            </button>
        </div>

    </form>
</div>
@endsection
