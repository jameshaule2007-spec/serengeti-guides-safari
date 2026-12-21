<?php

namespace App\Providers;

use App\Support\Content;
use App\Support\Menu;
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
        // $site inapatikana kwenye kila view (jina, simu, email, WhatsApp...)
        View::share('site', Content::site());

        View::composer('partials.header', fn ($view) => $view->with('items', Menu::items()));
        View::composer('partials.footer', fn ($view) => $view->with([
            'hours' => Content::hours(),
            'destinations' => Content::destinations()->where('featured', true),
        ]));
    }
}
