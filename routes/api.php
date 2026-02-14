<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::post('categories', [CategoryController::class, 'create']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'detail']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'delete']);

Route::post('subcategories', [SubCategoryController::class, 'create']);
Route::get('subcategories', [SubCategoryController::class, 'index']);
Route::get('subcategories/{id}', [SubCategoryController::class, 'detail']);
Route::put('subcategories/{id}', [SubCategoryController::class, 'update']);
Route::delete('subcategories/{id}', [SubCategoryController::class, 'delete']);


Route::post('/products', [ProductController::class, 'create']);
Route::get('products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'detail']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'delete']);
