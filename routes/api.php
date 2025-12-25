<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;


//------------------ Auth Module ------------------//
Route::controller(AuthController::class)->group(function () {
    Route::post('/login', 'login');
    Route::post('/register', 'register');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

//------------------ Category Module ------------------//
Route::prefix('/categories')->controller(CategoryController::class)->group(function () {
    Route::get('/show', 'show');
    Route::post('/create', 'create')->middleware('auth:sanctum');
    Route::put('/update/{id}', 'update')->middleware('auth:sanctum');
    Route::delete('/delete/{id}', 'delete')->middleware('auth:sanctum');
});

//------------------ Product Module ------------------//
Route::prefix('/products')->controller(ProductController::class)->group(function () {
    Route::get('/show', 'show');
    Route::get('/show/{id}', 'showById');
    Route::post('/create', 'create');
    Route::put('/update/{id}', 'update');
    Route::delete('/delete/{id}', 'delete');
});

//------------------ Cart Module ------------------//
Route::prefix('/cart')->middleware('auth:sanctum')->controller(CartController::class)->group(function () {
    Route::get('/show', 'show');
    Route::post('/add', 'add');
    Route::delete('/remove/{id}', 'remove');
});

//------------------ order Module ------------------//
Route::controller(OrderController::class)->group(function () {
    Route::get('/show', 'show');
    Route::get('/show/{id}', 'showById');
    Route::post('/create', 'create');
    Route::put('/update/{id}', 'update');
    Route::delete('/delete/{id}', 'delete');
});

