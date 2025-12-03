<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/categories', 'categories')->name('categories');
Route::view('/products', 'products')->name('products');
