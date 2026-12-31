<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;

class ProduitApiController extends Controller
{
    public function index()
    {
        return response()->json(Produit::with('ferme', 'categorie')->paginate(10));
    }

    public function show(Produit $produit)
    {
        return response()->json($produit->load('ferme.agriculteur', 'categorie', 'avis'));
    }
}