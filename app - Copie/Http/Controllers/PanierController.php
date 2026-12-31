<?php

namespace App\Http\Controllers;

use App\Models\{DetailPanier, Panier, Produit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanierController extends Controller
{
    private function panier(): Panier
    {
        return Panier::firstOrCreate(['id_client' => Auth::id(), 'statut' => 'actif']);
    }

    public function show()
    {
        $panier = $this->panier()->load('details.produit');
        $total = $panier->details->sum(fn($d) => $d->quantite * $d->produit->prix);
        return view('panier.show', compact('panier', 'total'));
    }

    public function ajouter(Request $r, Produit $produit)
    {
        if (!Auth::check()) {
            return redirect()->guest(route('login'))
                ->with('info', 'Connectez-vous ou créez un compte pour ajouter ce produit à votre panier.');
        }

        $r->validate(['quantite' => 'required|integer|min:1']);
        $panier = $this->panier();

        $d = DetailPanier::firstOrNew(['id_panier' => $panier->id_panier, 'id_produit' => $produit->id_produit]);
        $d->quantite = min(($d->quantite ?? 0) + $r->quantite, $produit->stock);
        $d->save();

        if ($r->has('acheter')) {
            return redirect()->route('commandes.checkout');
        }

        return redirect()->route('panier.show')->with('succes', 'Produit ajouté au panier.');
    }

    public function modifier(Request $r, DetailPanier $detail)
    {
        abort_unless($detail->panier->id_client === Auth::id(), 403);
        $r->validate(['quantite' => 'required|integer|min:1']);
        $detail->update(['quantite' => min($r->quantite, $detail->produit->stock)]);
        return back()->with('succes', 'Quantité mise à jour.');
    }

    public function supprimer(DetailPanier $detail)
    {
        abort_unless($detail->panier->id_client === Auth::id(), 403);
        $detail->delete();
        return back()->with('succes', 'Produit retiré du panier.');
    }
}
