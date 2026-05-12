<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tracker.dashboard');
});

Route::get('/tracker-dashboard', function () {
    return view('tracker-dashboard');
})->name('tracker.dashboard');