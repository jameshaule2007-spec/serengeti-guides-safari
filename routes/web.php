<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
 * Kurasa zote za website, kwa lugha tatu:
 *   Kiingereza bila prefix (/safaris), Kifaransa /fr/safaris, Kiitaliano /it/safaris.
 * Majina ya routes: 'safaris' (en), 'fr.safaris', 'it.safaris'.
 */
$pages = function () {
    Route::controller(PageController::class)->group(function () {
        Route::get('/', 'home')->name('home');
        Route::get('/safaris', 'safaris')->name('safaris');
        Route::get('/safaris/{slug}', 'safari')->name('safari');
        Route::get('/day-trips', 'dayTrips')->name('day-trips');
        Route::get('/trekking', 'trekking')->name('trekking');
        Route::get('/great-migration', 'migration')->name('migration');
        Route::get('/destinations', 'destinations')->name('destinations');
        Route::get('/destinations/{slug}', 'destination')->name('destination');
        Route::get('/guides', 'guides')->name('guides');
        Route::get('/guides/{slug}', 'guide')->name('guide');
        Route::get('/gallery', 'gallery')->name('gallery');
        Route::get('/about', 'about')->name('about');
        Route::get('/reviews', 'reviews')->name('reviews');
        Route::get('/blog', 'blog')->name('blog');
        Route::get('/blog/{slug}', 'post')->name('post');
        Route::get('/faq', 'faq')->name('faq');
        Route::get('/search', 'search')->name('search');
        Route::get('/terms', 'legal')->defaults('page', 'terms')->name('terms');
        Route::get('/privacy', 'legal')->defaults('page', 'privacy')->name('privacy');
    });

    // Fomu
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.send');
    Route::get('/contact-us', [ContactController::class, 'contactUs'])->name('contact-us');
    Route::post('/contact-us', [ContactController::class, 'message'])->middleware('throttle:5,1')->name('contact-us.send');
    Route::post('/newsletter', [ContactController::class, 'newsletter'])->middleware('throttle:5,1')->name('newsletter');

    // Journal ya zamani sasa inaitwa Blog
    Route::get('/journal', fn () => redirect(lang_url('/blog'), 301));
    Route::get('/journal/{slug}', fn (string $slug) => redirect(lang_url('/blog/'.$slug), 301));
};

Route::group([], $pages);
Route::prefix('fr')->name('fr.')->group($pages);
Route::prefix('it')->name('it.')->group($pages);

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
