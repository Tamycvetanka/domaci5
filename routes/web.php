<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\ShopController;

Route::get('/', [HomepageController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');


