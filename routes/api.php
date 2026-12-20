<?php

use App\Http\Controllers\Api\ProduitApiController;
use Illuminate\Support\Facades\Route;

Route::get('/produits', [ProduitApiController::class, 'index']);
Route::get('/produits/{produit}', [ProduitApiController::class, 'show']);