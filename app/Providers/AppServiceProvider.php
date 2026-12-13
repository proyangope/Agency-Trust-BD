<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $defaults = [
                'site_name' => 'AgencyTrust BD',
                'footer_description' => 'A document-verified directory and consultation network for Bangladeshi students and migrant workers.',
                'support_email' => 'hello@agencytrustbd.com',
                'support_phone' => '+880 1700-000000',
                'address' => 'Dhanmondi, Dhaka, Bangladesh',
                'facebook_url' => '',
                'instagram_url' => '',
                'linkedin_url' => '',
                'youtube_url' => '',
                'whatsapp_url' => '',
                'copyright_text' => 'AgencyTrust BD. All rights reserved.',
                'privacy_title' => 'Privacy Policy',
                'terms_title' => 'Terms of Service',
                'scam_title' => 'Scam Reporting',
            ];

            $settings = $defaults;
            if (Schema::hasTable('site_settings')) {
                foreach (array_keys($defaults) as $key) {
                    $settings[$key] = SiteSetting::value($key, $defaults[$key]);
                }
            }

            $view->with('siteSettings', $settings);
        });
    }
}
