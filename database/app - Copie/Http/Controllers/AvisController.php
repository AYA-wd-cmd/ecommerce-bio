<?php

namespace App\Http\Controllers;

use App\Models\{Avis, Produit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function store(Request $r, Produit $produit)
    {
        $data = $r->validate(['note' => 'required|integer|min:1|max:5', 'commentaire' => 'nullable|string|max:500']);

        Avis::updateOrCreate(
            ['id_client' => Auth::id(), 'id_produit' => $produit->id_produit],
            ['note' => $data['note'], 'commentaire' => $data['commentaire'] ?? null, 'date_avis' => now()]
        );

        return back()->with('succes', 'Merci pour votre avis !');
    }
}
