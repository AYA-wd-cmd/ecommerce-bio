<?php

namespace App\Http\Controllers;

use App\Models\{Commande, DetailCommande, Livraison, Paiement, Panier};
use Carbon\Carbon;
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

    private function luhnValide(string $numero): bool
    {
        $somme = 0;
        $alterne = false;
        for ($i = strlen($numero) - 1; $i >= 0; $i--) {
            $chiffre = (int) $numero[$i];
            if ($alterne) {
                $chiffre *= 2;
                if ($chiffre > 9) $chiffre -= 9;
            }
            $somme += $chiffre;
            $alterne = !$alterne;
        }
        return $somme % 10 === 0;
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
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'adresse_livraison' => 'required|string|max:255',
            'mode_paiement' => 'required|in:carte,livraison,virement',
        ]);

        $panier = $this->panierActif();
        if (!$panier || $panier->details->isEmpty()) {
            return redirect()->route('panier.show')->withErrors('Votre panier est vide.');
        }

        $livraisonDirecte = $r->mode_paiement === 'livraison';
        $commande = null;

        DB::transaction(function () use ($r, $panier, $livraisonDirecte, &$commande) {
            $total = 0;
            foreach ($panier->details as $d) {
                $d->setRelation('produit', \App\Models\Produit::lockForUpdate()->find($d->id_produit));
                if ($d->quantite > $d->produit->stock) {
                    throw ValidationException::withMessages(['stock' => "Stock insuffisant pour {$d->produit->nom_produit}."]);
                }
                $total += $d->quantite * $d->produit->prix;
            }

            Auth::user()->update([
                'nom' => $r->nom,
                'prenom' => $r->prenom,
                'telephone' => $r->telephone,
                'adresse' => $r->adresse_livraison,
            ]);

            $commande = Commande::create([
                'date_commande' => now(), 'montant_total' => $total,
                'statut' => $livraisonDirecte ? 'confirmée' : 'en attente de paiement',
                'id_client' => Auth::id(),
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
                'date_livraison' => $livraisonDirecte ? now()->addDay()->toDateString() : null,
                'statut' => $livraisonDirecte ? 'en préparation' : 'en attente de paiement',
                'id_commande' => $commande->id_commande,
            ]);

            Paiement::create([
                'montant' => $total, 'mode_paiement' => $r->mode_paiement,
                'date_paiement' => now(),
                'statut' => $livraisonDirecte ? 'à payer à la livraison' : 'en attente',
                'id_commande' => $commande->id_commande,
            ]);

            $panier->update(['statut' => 'validé']);
        });

        return match ($r->mode_paiement) {
            'carte' => redirect()->route('commandes.carte', $commande),
            'virement' => redirect()->route('commandes.virement', $commande),
            default => redirect()->route('commandes.confirmation', $commande),
        };
    }

    public function paiementCarte(Commande $commande)
    {
        abort_unless($commande->id_client === Auth::id(), 403);
        $commande->load('paiement');

        if ($commande->paiement->mode_paiement !== 'carte' || $commande->paiement->statut === 'payé') {
            return redirect()->route('commandes.confirmation', $commande);
        }
        return view('commandes.carte', compact('commande'));
    }

    public function payerCarte(Request $r, Commande $commande)
    {
        abort_unless($commande->id_client === Auth::id(), 403);
        $commande->load('paiement', 'livraison');

        if ($commande->paiement->mode_paiement !== 'carte' || $commande->paiement->statut === 'payé') {
            return redirect()->route('commandes.confirmation', $commande);
        }

        $r->merge(['numero_carte' => preg_replace('/\D/', '', (string) $r->numero_carte)]);

        $r->validate([
            'titulaire' => 'required|string|max:100',
            'numero_carte' => ['required', 'digits_between:13,19', function ($attribut, $valeur, $echec) {
                if (!$this->luhnValide($valeur)) {
                    $echec('Le numéro de carte est invalide.');
                }
            }],
            'expiration' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'cvv' => 'required|digits_between:3,4',
        ], [
            'expiration.regex' => "La date d'expiration doit être au format MM/AA (exemple : 09/28).",
            'numero_carte.digits_between' => 'Le numéro de carte doit contenir entre 13 et 19 chiffres.',
            'cvv.digits_between' => 'Le code CVV doit contenir 3 ou 4 chiffres.',
        ]);

        [$mois, $annee] = explode('/', $r->expiration);
        $finValidite = Carbon::createFromDate(2000 + (int) $annee, (int) $mois, 1)->endOfMonth();
        if ($finValidite->isPast()) {
            return back()->withErrors(['expiration' => 'Cette carte est expirée.'])
                ->withInput($r->only('titulaire', 'expiration'));
        }

        // Le numéro de carte et le CVV ne sont JAMAIS enregistrés.
        DB::transaction(function () use ($commande) {
            $commande->paiement->update(['statut' => 'payé', 'date_paiement' => now()]);
            $commande->update(['statut' => 'confirmée']);
            $commande->livraison->update([
                'statut' => 'en préparation',
                'date_livraison' => now()->addDay()->toDateString(),
            ]);
        });

        return redirect()->route('commandes.confirmation', $commande)->with('succes', 'Paiement réussi !');
    }

    public function virement(Commande $commande)
    {
        abort_unless($commande->id_client === Auth::id(), 403);
        $commande->load('paiement');

        if ($commande->paiement->mode_paiement !== 'virement' || $commande->statut === 'confirmée') {
            return redirect()->route('commandes.confirmation', $commande);
        }
        return view('commandes.virement', compact('commande'));
    }

    public function confirmation(Commande $commande)
    {
        abort_unless($commande->id_client === Auth::id(), 403);
        $commande->load('livraison', 'paiement');
        return view('commandes.confirmation', compact('commande'));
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