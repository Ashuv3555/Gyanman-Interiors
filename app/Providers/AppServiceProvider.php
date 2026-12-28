<?php

namespace App\Providers;

use App\Models\NavigationItem;
use App\Services\SettingsService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
        $this->app->singleton(WhatsAppService::class);
    }

    public function boot(): void
    {
        // Share global settings + nav with every view
        View::composer('*', function ($view) {
            $settings = app(SettingsService::class);
            $whatsapp = app(WhatsAppService::class);

            $view->with([
                'brand' => $settings->brand(),
                'siteColors' => $settings->colors(),
                'cssVariables' => $settings->cssVariables(),
                'instagramUrl' => $settings->instagram(),
                'instagramHandle' => $settings->instagramHandle(),
                'waDisplayNumber' => $whatsapp->displayNumber(),
                'waFloatingEnabled' => $whatsapp->floatingEnabled(),
                'waFloatingPosition' => $whatsapp->floatingPosition(),
                'headerNav' => NavigationItem::active()->location('header')->get(),
                'footerCol1' => NavigationItem::active()->location('footer_col_1')->get(),
                'footerCol2' => NavigationItem::active()->location('footer_col_2')->get(),
                'footerCol3' => NavigationItem::active()->location('footer_col_3')->get(),
                'footerConfig' => $settings->footer(),
            'logoLight' => \App\Models\SiteSetting::get('brand', 'logo_light', ''),
            'logoDark' => \App\Models\SiteSetting::get('brand', 'logo_dark', ''),
            'faviconPath' => \App\Models\SiteSetting::get('brand', 'favicon', ''),
            'design' => $settings->design(),
            'designOptions' => config('designs', []),
            ]);
        });
    }
}
