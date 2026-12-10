<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Kurasa zote za website
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/safaris', 'safaris')->name('safaris');
    Route::get('/safaris/{slug}', 'safari')->name('safari');
    Route::get('/great-migration', 'migration')->name('migration');
    Route::get('/destinations', 'destinations')->name('destinations');
    Route::get('/destinations/{slug}', 'destination')->name('destination');
    Route::get('/guides', 'guides')->name('guides');
    Route::get('/guides/{slug}', 'guide')->name('guide');
    Route::get('/about', 'about')->name('about');
    Route::get('/reviews', 'reviews')->name('reviews');
    Route::get('/journal', 'journal')->name('journal');
    Route::get('/journal/{slug}', 'post')->name('post');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/terms', 'legal')->defaults('page', 'terms')->name('terms');
    Route::get('/privacy', 'legal')->defaults('page', 'privacy')->name('privacy');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
});

// Fomu
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.send');
Route::post('/newsletter', [ContactController::class, 'newsletter'])->middleware('throttle:5,1')->name('newsletter');
