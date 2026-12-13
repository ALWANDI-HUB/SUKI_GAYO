<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share WhatsApp URL with all views
        View::composer('*', function ($view) {
            try {
                $waNumber  = Setting::get('whatsapp_number', '6281234567890');
                $siteName  = Setting::get('site_name', 'SUKI GAYO');
                $tagline   = Setting::get('site_tagline', 'Kopi Gayo Specialty');
                $email     = Setting::get('contact_email', 'hello@sukigayo.com');
                $address   = Setting::get('contact_address', 'Dataran Tinggi Gayo, Takengon, Aceh Tengah');
                $view->with([
                    'globalWhatsappNumber' => $waNumber,
                    'globalWhatsappUrl'    => "https://wa.me/{$waNumber}",
                    'globalSiteName'       => $siteName,
                    'globalTagline'        => $tagline,
                    'globalContactEmail'   => $email,
                    'globalContactAddress' => $address,
                ]);
            } catch (\Exception $e) {
                // Silently fail if settings table doesn't exist yet
                $view->with([
                    'globalWhatsappNumber' => '6281234567890',
                    'globalWhatsappUrl'    => 'https://wa.me/6281234567890',
                    'globalSiteName'       => 'SUKI GAYO',
                    'globalTagline'        => 'Kopi Gayo Specialty',
                    'globalContactEmail'   => 'hello@sukigayo.com',
                    'globalContactAddress' => 'Dataran Tinggi Gayo, Takengon, Aceh Tengah',
                ]);
            }
        });
    }
}
