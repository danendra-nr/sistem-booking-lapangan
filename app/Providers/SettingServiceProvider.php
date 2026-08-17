<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        try {
            $appNameSetting = \App\Models\Setting::where('key', 'app_name')->first();
            $appName = $appNameSetting ? $appNameSetting->value : 'ArenaBooking';

            $contactPhoneSetting = \App\Models\Setting::where('key', 'contact_phone')->first();
            $contactPhone = $contactPhoneSetting ? $contactPhoneSetting->value : '';
        } catch (\Exception $e) {
            $appName = 'ArenaBooking';
            $contactPhone = '';
        }
        
        \Illuminate\Support\Facades\View::share('appName', $appName);
        \Illuminate\Support\Facades\View::share('contactPhone', $contactPhone);
    }
}
