<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WordController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/words',[WordController::class, 'index']);
Route::get('/categpries', [CategoryController::class, 'index']);
Route::get('/word/$id', [WordController::class], 'index');