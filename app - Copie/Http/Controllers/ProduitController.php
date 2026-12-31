<?php

namespace App\Http\Controllers;

use App\Models\{Categorie, Ferme, Produit};
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function accueil()
    {
        return view('accueil', [
            'produits' => Produit::with('ferme', 'categorie')->latest()->take(8)->get(),
            'categories' => Categorie::all(),
            'fermes' => Ferme::with('agriculteur')->get(),
        ]);
    }

    public function index(Request $r)
    {
        $q = Produit::with('ferme', 'categorie');
        if ($r->filled('q')) $q->where('nom_produit', 'like', '%' . $r->q . '%');
        if ($r->filled('categorie')) $q->where('id_categorie', $r->categorie);
        if ($r->filled('ferme')) $q->where('id_ferme', $r->ferme);

        return view('produits.index', [
            'produits' => $q->paginate(9)->withQueryString(),
            'categories' => Categorie::all(),
            'fermes' => Ferme::all(),
        ]);
    }

    public function show(Produit $produit)
    {
        $produit->load('ferme.agriculteur', 'categorie', 'avis.client');
        return view('produits.show', compact('produit'));
    }
}
