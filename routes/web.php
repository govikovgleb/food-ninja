<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class);
Route::get('/{shortCode}', RedirectController::class)->where('shortCode', '[a-zA-Z0-9]{7}');
