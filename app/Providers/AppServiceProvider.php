<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; 
use App\Models\SocialSetting;
use App\Models\Contact;
use App\Models\ProductService;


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
        View::composer(
            ['partials.header', 'partials.footer','web.blog-details', ], // ✅ BOTH
            function ($view) {
                $view->with([
                    'socialSetting' => SocialSetting::first(),
                    'contactInfo'   => Contact::first(),
                    'productService' => ProductService::where('status', 1)->get(),
                ]);
            }
        );
    }
}
