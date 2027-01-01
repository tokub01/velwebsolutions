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

    // One page per kind of software, one for the town and the guides: what people look for in a search engine.
    Route::view('/erp-software', 'pages.service', ['key' => 'erp'])->name('erp');
    Route::view('/crm-software', 'pages.service', ['key' => 'crm'])->name('crm');
    Route::view('/website-erstellen-lassen', 'pages.service', ['key' => 'websites'])->name('websites');
    Route::view('/app-entwickeln-lassen', 'pages.service', ['key' => 'app'])->name('app-entwicklung');
    Route::view('/webdesign-krefeld', 'pages.webdesign-krefeld')->name('krefeld');
    Route::view('/ratgeber', 'pages.ratgeber.index')->name('ratgeber');
    Route::view('/ratgeber/was-kostet-eine-website', 'pages.ratgeber.website-kosten')->name('ratgeber.website-kosten');
    Route::view('/ratgeber/individualsoftware-oder-standardsoftware', 'pages.ratgeber.individualsoftware')->name('ratgeber.individualsoftware');
    Route::view('/datenschutz', 'pages.datenschutz')->name('datenschutz');
});

// The former technology page is a section of the services page now; old links keep working.
Route::permanentRedirect('/technologien', '/leistungen#technik');

// The contact page carries a fresh encrypted timestamp for the spam check, so it must not come from the edge cache.
Route::view('/kontakt', 'pages.kontakt')->middleware('cache.headers:no_store')->name('kontakt');
Route::post('/kontakt', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('kontakt.store');
// Forms on cached pages fetch their timestamp here once the visitor starts filling them in.
Route::get('/kontakt/token', [ContactController::class, 'token'])->middleware('cache.headers:no_store')->name('kontakt.token');
