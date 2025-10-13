<?php

namespace App\Providers;

use App\Models\AboutSection;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;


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
        View::composer('*', function ($view) {
            $footer = AboutSection::whereIn('type', ['kontak', 'footer'])->get()
                ->mapWithKeys(function ($item) {
                    $key = strtolower(trim($item->judul));
                    return [$key => $item];
                });

            $view->with('footer', $footer);
        });
    }
}
