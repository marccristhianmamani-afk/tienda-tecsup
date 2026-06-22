<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\PokemonController;


Route::get('/', [StoreController::class, 'index']);
Route::get('/checkout/{product}', [StoreController::class, 'checkout']);
Route::post('/checkout/{product}', [StoreController::class, 'processCheckout']);
Route::get('/pokemon', [PokemonController::class, 'index']);
