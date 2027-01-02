<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Static marketing pages; all interactivity runs client-side (Alpine.js).
// They are the same for every visitor and set no cookies, so the Laravel Cloud edge (Cloudflare) may keep them for
// an hour (s-maxage) and browsers for five minutes. Crawlers then hit the edge instead of waking the hibernating app;
// the edge cache is purged on every deploy.
Route::middleware('cache.headers:public;max_age=300;s_maxage=3600;etag')->group(function () {
    Route::view('/', 'pages.home')->name('home');
    Route::view('/preise', 'pages.preise')->name('preise');
    Route::view('/ueber-mich', 'pages.ueber-mich')->name('ueber-mich');
    Route::view('/faq', 'pages.faq')->name('faq');
    Route::view('/impressum', 'pages.impressum')->name('impressum');

    // The offer, the care for it, the town and the guide: what people look for in a search engine.
    Route::view('/website-erstellen-lassen', 'pages.website')->name('websites');
    Route::view('/website-pflege', 'pages.website-pflege')->name('pflege');
    Route::view('/webdesign-krefeld', 'pages.webdesign-krefeld')->name('krefeld');
    Route::view('/ratgeber/was-kostet-eine-website', 'pages.ratgeber.website-kosten')->name('ratgeber.website-kosten');
    Route::view('/datenschutz', 'pages.datenschutz')->name('datenschutz');
});

// Pages of the former, wider offer; old links and search results lead to the website pages.
Route::permanentRedirect('/leistungen', '/website-erstellen-lassen');
Route::permanentRedirect('/erp-software', '/website-erstellen-lassen');
Route::permanentRedirect('/crm-software', '/website-erstellen-lassen');
Route::permanentRedirect('/app-entwickeln-lassen', '/website-erstellen-lassen');
Route::permanentRedirect('/technologien', '/website-erstellen-lassen#technik');
Route::permanentRedirect('/ratgeber', '/ratgeber/was-kostet-eine-website');
Route::permanentRedirect('/ratgeber/individualsoftware-oder-standardsoftware', '/ratgeber/was-kostet-eine-website');

// The contact page carries a fresh encrypted timestamp for the spam check, so it must not come from the edge cache.
Route::view('/kontakt', 'pages.kontakt')->middleware('cache.headers:no_store')->name('kontakt');
Route::post('/kontakt', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('kontakt.store');
// Forms on cached pages fetch their timestamp here once the visitor starts filling them in.
Route::get('/kontakt/token', [ContactController::class, 'token'])->middleware('cache.headers:no_store')->name('kontakt.token');
