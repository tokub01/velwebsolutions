<?php

use Illuminate\Support\Facades\Route;

// Static marketing pages; all interactivity runs client-side (Alpine.js).
Route::view('/', 'pages.home')->name('home');
Route::view('/leistungen', 'pages.leistungen')->name('leistungen');
Route::view('/ueber-mich', 'pages.ueber-mich')->name('ueber-mich');
Route::view('/technologien', 'pages.technologien')->name('technologien');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/kontakt', 'pages.kontakt')->name('kontakt');
Route::view('/impressum', 'pages.impressum')->name('impressum');
Route::view('/datenschutz', 'pages.datenschutz')->name('datenschutz');
