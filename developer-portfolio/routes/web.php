<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $portfolio = config('portfolio');
    $resume = ltrim($portfolio['resume'], '/');
    $resumeAvailable = str_ends_with(strtolower($resume), '.pdf') && is_file(public_path($resume));

    return view('portfolio', compact('portfolio', 'resumeAvailable'));
})->name('portfolio');
