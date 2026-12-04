<?php

use Illuminate\Support\Facades\Route;

// Static marketing pages; all interactivity runs client-side (Alpine.js).
// They are the same for every visitor and set no cookies, so the Laravel Cloud edge (Cloudflare) may keep them for
// an hour (s-maxage) and browsers for five minutes. Crawlers then hit the edge instead of waking the hibernating app;
// the edge cache is purged on every deploy.
Route::middleware('cache.headers:public;max_age=300;s_maxage=3600;etag')->group(function () {
    Route::view('/', 'pages.home')->name('home');
    Route::view('/leistungen', 'pages.leistungen')->name('leistungen');
    Route::view('/ueber-mich', 'pages.ueber-mich')->name('ueber-mich');
    Route::view('/technologien', 'pages.technologien')->name('technologien');
    Route::view('/faq', 'pages.faq')->name('faq');
    Route::view('/kontakt', 'pages.kontakt')->name('kontakt');
    Route::view('/impressum', 'pages.impressum')->name('impressum');
    Route::view('/datenschutz', 'pages.datenschutz')->name('datenschutz');
});
