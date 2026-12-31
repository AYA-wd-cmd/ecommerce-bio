<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProduitApiController;
use Illuminate\Support\Facades\Route;

Route::post('/connexion', [AuthApiController::class, 'connexion'])->middleware('throttle:5,1');

Route::get('/produits', [ProduitApiController::class, 'index']);
Route::get('/produits/{produit}', [ProduitApiController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/produits', [ProduitApiController::class, 'store']);
    Route::put('/produits/{produit}', [ProduitApiController::class, 'update']);
    Route::delete('/produits/{produit}', [ProduitApiController::class, 'destroy']);
});