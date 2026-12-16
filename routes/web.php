<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok']))->name('health');

Route::view('/', 'pages.accueil')->name('accueil');
Route::view('/a-propos', 'pages.a-propos')->name('a-propos');
Route::view('/contact', 'pages.contact')->name('contact');
