<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Static marketing pages; all interactivity runs client-side (Alpine.js).
// They are the same for every visitor and set no cookies, so the Laravel Cloud edge (Cloudflare) may keep them for
// an hour (s-maxage) and browsers for five minutes. Crawlers then hit the edge instead of waking the hibernating app;
// the edge cache is purged on every deploy.
Route::middleware('cache.headers:public;max_age=300;s_maxage=3600;etag')->group(function () {
    Route::view('/', 'pages.home')->name('home');
    Route::view('/leistungen', 'pages.leistungen')->name('leistungen');
    Route::view('/preise', 'pages.preise')->name('preise');
    Route::view('/ueber-mich', 'pages.ueber-mich')->name('ueber-mich');
    Route::view('/faq', 'pages.faq')->name('faq');
    Route::view('/impressum', 'pages.impressum')->name('impressum');
    Route::view('/datenschutz', 'pages.datenschutz')->name('datenschutz');
});

// The former technology page is a section of the services page now; old links keep working.
Route::permanentRedirect('/technologien', '/leistungen#technik');

// The contact page carries a fresh encrypted timestamp for the spam check, so it must not come from the edge cache.
Route::view('/kontakt', 'pages.kontakt')->middleware('cache.headers:no_store')->name('kontakt');
Route::post('/kontakt', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('kontakt.store');
