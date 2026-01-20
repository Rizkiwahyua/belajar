<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HaloController;
use App\Http\Controllers\sahamController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', [HaloController::class, 'index']);


Route::get('/saham', [sahamController::class, 'index']);
Route::get('/saham/create', [sahamController::class, 'create']);
Route::post('/saham/store', [sahamController::class, 'store']);


Route::get('/saham/edit/{id}', [SahamController::class, 'edit']);
Route::post('/saham/update/{id}', [SahamController::class, 'update']);
Route::get('/saham/delete/{id}', [SahamController::class, 'destroy']);