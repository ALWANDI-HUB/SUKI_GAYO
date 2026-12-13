@extends('layouts.public')

@section('title', 'Hubungi Kami — ' . $globalSiteName)
@section('description', 'Hubungi langsung tim SUKI GAYO melalui WhatsApp resmi untuk konsultasi, pemesanan kopi specialty Gayo, dan kemitraan roastery.')

@section('content')

{{-- Hero Header --}}
<section class="py-20 lg:py-24 relative overflow-hidden text-white" style="background-color: #1B4332;">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice">
            <defs>
                <pattern id="contact-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                    <circle cx="10" cy="10" r="1.5" fill="white"/>
                </pattern>
            </defs>
            <rect width="100" height="100" fill="url(#contact-pattern)"/>
        </svg>
    </div>

    <div class="container-site relative z-10 text-center max-w-2xl mx-auto">
        <span class="section-label" style="color: #D4A373;">Kontak Resmi</span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white mt-3 mb-4 leading-tight">
            Terhubung Langsung dengan SUKI GAYO
        </h1>
        <p class="text-green-100/80 text-base sm:text-lg leading-relaxed">
            Kami siap melayani kebutuhan biji kopi specialty, sampel cupping, maupun kerja sama roastery dan kedai kopi Anda melalui WhatsApp resmi.
        </p>
    </div>
</section>

{{-- Main Content Section --}}
<section class="section" style="background-color: #FDFBF7;">
    <div class="container-site">

        {{-- Contact Cards --}}
        <div class="grid md:grid-cols-3 gap-6 mb-16">
            {{-- WhatsApp Official Card --}}
            <div class="card p-8 border-2 border-emerald-500/30 bg-white relative overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-bl-full pointer-events-none"></div>
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </div>
                    <span class="badge bg-emerald-50 text-emerald-700 border border-emerald-200/80 mb-2">
                        Respon Cepat &bull; Official
                    </span>
                    <h3 class="font-serif font-bold text-xl text-gray-900 mb-1">WhatsApp Official</h3>
                    <p class="text-xs text-gray-500 mb-4">Saluran tercepat untuk pemesanan & konsultasi produk.</p>
                    <div class="font-mono text-base font-semibold text-gray-800 mb-5">
                        +{{ $globalWhatsappNumber }}
                    </div>
                </div>
                <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener" class="btn-whatsapp w-full justify-center text-sm py-3">
                    Buka Chat WhatsApp
                </a>
            </div>

            {{-- Alamat Kebun --}}
            <div class="card p-8 bg-white flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-[#D4A373] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="badge bg-stone-100 text-stone-700 border border-stone-200/60 mb-2">
                        Pusat Asal Kopi
                    </span>
                    <h3 class="font-serif font-bold text-xl text-gray-900 mb-1">Kebun & Pengolahan</h3>
                    <p class="text-xs text-gray-500 mb-4">Pusat perkebunan dan penyortiran ceri kopi Gayo.</p>
                    <div class="text-sm text-gray-700 leading-relaxed font-medium mb-5">
                        {{ $globalContactAddress }}
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 text-xs text-gray-600">
                    Ketinggian 1.400 – 1.700 MDPL, Aceh
                </div>
            </div>

            {{-- Email Korespondensi --}}
            <div class="card p-8 bg-white flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#1B4332] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="badge bg-stone-100 text-stone-700 border border-stone-200/60 mb-2">
                        Administrasi & Legal
                    </span>
                    <h3 class="font-serif font-bold text-xl text-gray-900 mb-1">Email Resmi</h3>
                    <p class="text-xs text-gray-500 mb-4">Untuk penawaran institusi atau pertanyaan dokumen.</p>
                    <div class="text-sm font-medium text-gray-800 font-mono mb-5">
                        {{ $globalContactEmail }}
                    </div>
                </div>
                <a href="mailto:{{ $globalContactEmail }}" class="btn-secondary w-full justify-center text-sm py-3">
                    Kirim Email
                </a>
            </div>
        </div>

        {{-- Interactive WhatsApp Pre-filled Inquiry Form --}}
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-100 shadow-sm max-w-3xl mx-auto mb-16"
             x-data="{
                 name: '',
                 topic: 'Pemesanan Kopi Specialty',
                 city: '',
                 note: '',
                 get whatsappLink() {
                     let text = 'Halo SUKI GAYO,\n\n';
                     text += 'Nama: ' + (this.name || '-') + '\n';
                     if (this.city) text += 'Kota: ' + this.city + '\n';
                     text += 'Keperluan: ' + this.topic + '\n';
                     if (this.note) text += 'Pesan: ' + this.note + '\n';
                     return 'https://wa.me/{{ $globalWhatsappNumber }}?text=' + encodeURIComponent(text);
                 }
             }">

            <div class="text-center mb-8">
                <span class="section-label text-[#D4A373]">Form Cepat WhatsApp</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-gray-900 mt-1 mb-2">
                    Kirim Pesan WhatsApp Langsung
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 max-w-lg mx-auto">
                    Isi detail di bawah ini, tombol akan secara otomatis memformat pesan WhatsApp yang rapi langsung ke tim kami.
                </p>
            </div>

            <div class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                            Nama Anda
                        </label>
                        <input type="text" x-model="name" placeholder="Contoh: Budi Santoso"
                               class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                            Kota Asal
                        </label>
                        <input type="text" x-model="city" placeholder="Contoh: Jakarta / Surabaya / Medan"
                               class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Keperluan Diskusi
                    </label>
                    <select x-model="topic"
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition">
                        <option value="Pemesanan Kopi Specialty">Pemesanan Kopi Specialty (Roasted Beans)</option>
                        <option value="Pasokan Green Bean / Biji Mentah">Pasokan Green Bean / Biji Mentah (Perkebunan)</option>
                        <option value="Kemitraan Kedai Kopi & Kafe">Kemitraan Kedai Kopi, Kafe, atau Restoran</option>
                        <option value="Konsultasi Profil Sangrai & Asal">Konsultasi Profil Rasa & Traceability</option>
                        <option value="Pertanyaan Umum">Pertanyaan Umum Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                        Catatan atau Detail Permintaan
                    </label>
                    <textarea x-model="note" rows="3" placeholder="Sebutkan varietas yang diminati, perkiraan volume, atau pertanyaan yang ingin disampaikan..."
                              class="w-full rounded-xl border-gray-200 text-sm focus:border-[#1B4332] focus:ring-[#1B4332] transition"></textarea>
                </div>

                <div class="pt-3 text-center">
                    <a :href="whatsappLink" target="_blank" rel="noopener"
                       class="btn-whatsapp w-full sm:w-auto sm:px-10 py-3.5 text-base justify-center inline-flex">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Lanjutkan ke WhatsApp
                    </a>
                </div>
            </div>
        </div>

        {{-- FAQ Section --}}
        <div class="max-w-2xl mx-auto" x-data="{ activeFaq: null }">
            <div class="text-center mb-10">
                <span class="section-label text-[#D4A373]">Tanya Jawab</span>
                <h2 class="text-2xl font-serif font-bold text-gray-900 mt-1">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="space-y-4">
                {{-- FAQ 1 --}}
                <div class="card p-5 bg-white cursor-pointer border border-gray-100" @click="activeFaq = (activeFaq === 1 ? null : 1)">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="font-serif font-semibold text-gray-900 text-sm sm:text-base">Bagaimana cara memesan kopi dari SUKI GAYO?</h3>
                        <span class="text-gray-600 font-bold transition-transform text-lg" :class="activeFaq === 1 ? 'rotate-45' : ''">+</span>
                    </div>
                    <div x-show="activeFaq === 1" x-collapse class="mt-3 pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Anda dapat langsung mengklik tombol WhatsApp pada katalog produk yang diminati. Tim kami akan menginformasikan ketersediaan stok, tanggal roasting terbaru, dan opsi pengiriman.
                    </div>
                </div>

                {{-- FAQ 2 --}}
                <div class="card p-5 bg-white cursor-pointer border border-gray-100" @click="activeFaq = (activeFaq === 2 ? null : 2)">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="font-serif font-semibold text-gray-900 text-sm sm:text-base">Apakah melayani pesanan Green Bean (biji mentah)?</h3>
                        <span class="text-gray-600 font-bold transition-transform text-lg" :class="activeFaq === 2 ? 'rotate-45' : ''">+</span>
                    </div>
                    <div x-show="activeFaq === 2" x-collapse class="mt-3 pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Ya, kami melayani pemesanan green bean bersertifikat mutu untuk roastery independen dengan kemasan goni ber-grainpro, lengkap dengan catatan lot traceability dari kebun.
                    </div>
                </div>

                {{-- FAQ 3 --}}
                <div class="card p-5 bg-white cursor-pointer border border-gray-100" @click="activeFaq = (activeFaq === 3 ? null : 3)">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="font-serif font-semibold text-gray-900 text-sm sm:text-base">Bagaimana pengiriman dilakukan dari Aceh?</h3>
                        <span class="text-gray-600 font-bold transition-transform text-lg" :class="activeFaq === 3 ? 'rotate-45' : ''">+</span>
                    </div>
                    <div x-show="activeFaq === 3" x-collapse class="mt-3 pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Kami bekerja sama dengan ekspedisi kargo darat dan udara terpercaya untuk pengiriman ke seluruh wilayah Indonesia maupun pengurusan dokumen ekspor internasional.
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
