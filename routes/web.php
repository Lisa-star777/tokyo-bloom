<?php

use App\Http\Controllers\{
    HomeController,
    CatalogController, 
    ProductController,
    OrderController,
    CertificateController,
    AboutController
};

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog/{category}', [CatalogController::class, 'show'])->name('catalog');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product');
Route::get('/order', [OrderController::class, 'index'])->name('order');
Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates');
Route::get('/about', [AboutController::class, 'index'])->name('about');