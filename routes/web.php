<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;



Route::get('/', [ProductController::class, 'index']);
Route::post('/product', [ProductController::class, 'store']);
Route::get('/product/edit/{id}', [ProductController::class, 'edit']);
Route::delete('/product/delete/{id}', [ProductController::class, 'delete']);
