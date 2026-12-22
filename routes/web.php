<?php

use Illuminate\Support\Facades\Route;

// The manifest route to the site.webmanifest (Peak tools `manifest/manifest`).
Route::get('site.webmanifest', fn () => response()
    ->view('manifest')
    ->header('Content-Type', 'application/manifest+json'))
    ->name('manifest');
