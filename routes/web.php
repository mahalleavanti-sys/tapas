<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/schedule', 'schedule')->name('schedule');
    Route::get('/pricing', 'pricing')->name('pricing');
    Route::get('/about', 'about')->name('about');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/contact', 'contact')->name('contact');

    // Legacy .html URLs redirected cleanly to canonical Laravel routes
    Route::redirect('/index.html', '/', 301);
    Route::redirect('/schedule.html', '/schedule', 301);
    Route::redirect('/pricing.html', '/pricing', 301);
    Route::redirect('/about.html', '/about', 301);
    Route::redirect('/blog.html', '/blog', 301);
    Route::redirect('/faq.html', '/faq', 301);
    Route::redirect('/contact.html', '/contact', 301);
    Route::get('/blogs/{slug}.html', fn (string $slug) => redirect()->route('blog.show', ['slug' => $slug], 301))
        ->where('slug', '[a-z0-9-]+');

    Route::get('/blogs/{slug}', 'blogPost')
        ->where('slug', '[a-z0-9-]+')
        ->name('blog.show');
});
