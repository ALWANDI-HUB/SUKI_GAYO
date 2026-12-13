<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@sukigayo.com'],
            [
                'name'     => 'Admin SUKI GAYO',
                'email'    => 'admin@sukigayo.com',
                'password' => Hash::make('sukigayo2024'),
            ]
        );

        // Seed default settings
        $defaults = [
            'whatsapp_number'   => '6281234567890',
            'site_name'         => 'SUKI GAYO',
            'site_tagline'      => 'Kopi Gayo Terbaik dari Tanah Gayo, Aceh',
            'site_description'  => 'SUKI GAYO menghadirkan kopi specialty grade terbaik dari dataran tinggi Gayo, Aceh. Dengan traceability penuh dari petani hingga cangkir.',
            'contact_email'     => 'hello@sukigayo.com',
            'contact_address'   => 'Aceh Tengah, Aceh, Indonesia',
            'instagram'         => '',
            'facebook'          => '',
            'youtube'           => '',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Seed authentic starter products
        \App\Models\Product::updateOrCreate(
            ['slug' => 'gayo-pantan-musara-specialty'],
            [
                'name'              => 'Gayo Pantan Musara Specialty',
                'slug'              => 'gayo-pantan-musara-specialty',
                'short_description' => 'Kopi arabika specialty grade dari lereng Bener Meriah dengan aroma melati dan rasa manis brown sugar yang lembut.',
                'description'       => "Ditanam oleh kelompok petani di ketinggian 1.500 mdpl di kawasan Pantan Musara, Bener Meriah. Biji kopi dipetik secara selektif (hanya buah merah matang sempurna) dan diproses secara Semi-Washed (Giling Basah) tradisional khas dataran tinggi Gayo yang disempurnakan.\n\nMemiliki keasaman sitrun yang jernih, body yang seimbang dan lembut, serta aftertaste manis buah yang tahan lama. Sangat cocok diseduh dengan metode manual brew V60, Aeropress, maupun espresso base yang menyegarkan.",
                'variety'           => 'Ateng Super & Tim-Tim',
                'origin'            => 'Bener Meriah, Aceh',
                'farm'              => 'Perkebunan Pantan Musara',
                'farmer'            => 'Kelompok Tani Pantan Musara',
                'elevation'         => '1.450 – 1.550 mdpl',
                'processing'        => 'Semi Washed (Giling Basah)',
                'harvest'           => 'Oktober – Februari',
                'flavor_notes'      => 'Brown Sugar, Jasmine Floral, Citrus Orange, Stone Fruit',
                'sca_score'         => 86.50,
                'lot_number'        => 'LOT-GY-PM-01',
                'status'            => 'published',
                'sort_order'        => 1,
            ]
        );

        \App\Models\Product::updateOrCreate(
            ['slug' => 'gayo-wine-process-reserve'],
            [
                'name'              => 'Gayo Wine Process Reserve',
                'slug'              => 'gayo-wine-process-reserve',
                'short_description' => 'Fermentasi anaerobik alami menghadirkan sensasi aroma anggur matang, nangka, dan keasaman berry yang eksotis.',
                'description'       => "Melalui proses fermentasi ceri kopi utuh dalam wadah kedap udara (anaerobic) selama beberapa hari sebelum dijemur perlahan di atas raised African beds.\n\nMenghasilkan profil rasa wine-y yang intens tanpa kandungan alkohol, diimbangi rasa manis alami kismis dan rempah hangat khas tanah Gayo. Ideal untuk penikmat specialty filter yang mencari karakter rasa berani dan aromatik tinggi.",
                'variety'           => 'Bourbon & Typica',
                'origin'            => 'Aceh Tengah, Gayo',
                'farm'              => 'Lereng Danau Lut Tawar',
                'farmer'            => 'Koperasi Kopi Berkelanjutan Gayo',
                'elevation'         => '1.550 – 1.650 mdpl',
                'processing'        => 'Anaerobic Natural (Wine Process)',
                'harvest'           => 'November – Januari',
                'flavor_notes'      => 'Dark Cherry, Ripe Grape, Raisin, Dark Chocolate, Spices',
                'sca_score'         => 87.25,
                'lot_number'        => 'LOT-GY-WN-02',
                'status'            => 'published',
                'sort_order'        => 2,
            ]
        );

        // Seed authentic starter article
        \App\Models\Article::updateOrCreate(
            ['slug' => 'filosofi-tanah-gayo-dan-ketinggian-kopi-specialty'],
            [
                'title'        => 'Filosofi Tanah Gayo: Mengapa Ketinggian 1.500 MDPL Menghasilkan Cita Rasa Istimewa?',
                'slug'         => 'filosofi-tanah-gayo-dan-ketinggian-kopi-specialty',
                'category'     => 'Edukasi Kopi',
                'excerpt'      => 'Menyingkap rahasia alam dataran tinggi Gayo di mana suhu mikro, tanah vulkanik, dan kabut pegunungan berpadu menciptakan arabica berkelas dunia.',
                'content'      => "Dataran Tinggi Gayo yang membentang di Kabupaten Aceh Tengah, Bener Meriah, dan Gayo Lues merupakan salah satu kawasan perkebunan arabika terluas dan terbaik di Asia Tenggara.\n\nBerada di ketinggian antara 1.200 hingga 1.700 meter di atas permukaan laut, tanaman kopi menikmati suhu rata-rata 16 hingga 22 derajat Celsius. Suhu sejuk ini memainkan peranan krusial: pohon kopi berfotosintesis secara perlahan, sehingga buah ceri kopi membutuhkan waktu lebih panjang untuk matang.\n\nPeriode pematangan yang lambat ini memungkinkan biji kopi menyerap nutrisi dan gula alami tanah vulkanik secara maksimal. Hasilnya adalah kepadatan biji kopi yang tinggi (high density beans), keasaman asam malat yang elegan, serta aroma floral yang kompleks.\n\nDi SUKI GAYO, kami memastikan setiap lot biji kopi yang kami hadirkan menghormati ekosistem ini—bekerja berdampingan dengan petani lokal, melestarikan pohon naungan, dan memproses panen dengan standar specialty.",
                'status'       => 'published',
                'published_at' => now()->subDays(3),
            ]
        );

        // Seed authentic certification
        \App\Models\Certification::updateOrCreate(
            ['name' => 'Indikasi Geografis Kopi Arabika Gayo (GI)'],
            [
                'name'               => 'Indikasi Geografis Kopi Arabika Gayo (GI)',
                'certificate_number' => 'ID G 000000005',
                'issuer'             => 'Masyarakat Perlindungan Kopi Gayo (MPKG) & DJKI',
                'issue_date'         => '2010-04-28',
                'description'        => 'Sertifikat Perlindungan Indikasi Geografis resmi yang menjamin keaslian dan karakteristik unik kopi arabika yang ditanam di dataran tinggi Gayo, Aceh.',
                'status'             => 'active',
                'is_visible'         => true,
                'sort_order'         => 1,
            ]
        );
    }
}
