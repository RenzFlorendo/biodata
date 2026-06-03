<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('biodata', BiodataController::class);
Route::get('/profile', [BiodataController::class, 'index'])->name('biodata.profile');
