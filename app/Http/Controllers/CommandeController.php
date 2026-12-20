<?php

namespace App\Http\Controllers;

use App\Models\{Commande, DetailCommande, Livraison, Paiement, Panier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Validation\ValidationException;

class CommandeController extends Controller
{
    private function panierActif()
    {
        return Panier::where('id_client', Auth::id())->where('statut', 'actif')
            ->with('details.produit')->first();
    }

    public function checkout()
    {
        $panier = $this->panierActif();
        if (!$panier || $panier->details->isEmpty()) {
            return redirect()->route('panier.show')->withErrors('Votre panier est vide.');
        }
        $total = $panier->details->sum(fn($d) => $d->quantite * $d->produit->prix);
        return view('commandes.checkout', compact('panier', 'total'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'adresse_livraison' => 'required|string|max:255',
            'mode_paiement' => 'required|in:carte,livraison,virement',
        ]);

        $panier = $this->panierActif();
        if (!$panier || $panier->details->isEmpty()) {
            return redirect()->route('panier.show')->withErrors('Votre panier est vide.');
        }

        $commande = null;

        DB::transaction(function () use ($r, $panier, &$commande) {
            $total = 0;
            foreach ($panier->details as $d) {
                if ($d->quantite > $d->produit->stock) {
                    throw ValidationException::withMessages(['stock' => "Stock insuffisant pour {$d->produit->nom_produit}."]);
                }
                $total += $d->quantite * $d->produit->prix;
            }

            $commande = Commande::create([
                'date_commande' => now(), 'montant_total' => $total,
                'statut' => 'confirmée', 'id_client' => Auth::id(),
            ]);

            foreach ($panier->details as $d) {
                DetailCommande::create([
                    'quantite' => $d->quantite, 'prix_unitaire' => $d->produit->prix,
                    'id_commande' => $commande->id_commande, 'id_produit' => $d->id_produit,
                ]);
                $d->produit->decrement('stock', $d->quantite);
            }

            Livraison::create([
                'adresse_livraison' => $r->adresse_livraison,
                'date_livraison' => now()->addDays(3)->toDateString(),
                'statut' => 'en préparation', 'id_commande' => $commande->id_commande,
            ]);

            Paiement::create([
                'montant' => $total, 'mode_paiement' => $r->mode_paiement,
                'date_paiement' => now(),
                'statut' => $r->mode_paiement === 'livraison' ? 'en attente' : 'payé',
                'id_commande' => $commande->id_commande,
            ]);

            $panier->update(['statut' => 'validé']);
        });

        return redirect()->route('commandes.show', $commande)->with('succes', 'Commande confirmée, merci !');
    }

    public function index()
    {
        $commandes = Commande::where('id_client', Auth::id())->with('livraison', 'paiement')->latest()->get();
        return view('commandes.index', compact('commandes'));
    }

    public function show(Commande $commande)
    {
        abort_unless($commande->id_client === Auth::id(), 403);
        $commande->load('details.produit', 'livraison', 'paiement');
        return view('commandes.show', compact('commande'));
    }
}
