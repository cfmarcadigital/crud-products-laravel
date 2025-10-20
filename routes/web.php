<?php

use App\Http\Controllers\Consumer\ProductConsumerController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::resource('products', ProductController::class)->middleware('auth');

Route::resource('products-consumer', ProductConsumerController::class)->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
