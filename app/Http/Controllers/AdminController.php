<?php

namespace App\Http\Controllers;

use App\Models\{Agriculteur, Commande, Ferme, Produit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Seul le compte ADMIN_EMAIL (fichier .env) a accès à ces pages.
    private function verifierAdmin(): void
    {
        $admin = config('admin.email');
        abort_unless($admin && Auth::user()->email === $admin, 403);
    }

    public function index()
    {
        $this->verifierAdmin();

        return view('admin.index', [
            'commandes' => Commande::with('client', 'livraison')->orderByDesc('id_commande')->paginate(10),
            'fermes' => Ferme::with('agriculteur')->withCount('produits')->get(),
            'agriculteurs' => Agriculteur::all(),
            'produits' => Produit::orderBy('nom_produit')->get(),
        ]);
    }

    public function commande(Request $request, Commande $commande)
    {
        $this->verifierAdmin();
        $data = $request->validate([
            'statut' => 'required|in:en attente de paiement,confirmée,annulée',
            'statut_livraison' => 'nullable|in:en attente de paiement,en préparation,expédiée,livrée',
        ]);

        $commande->update(['statut' => $data['statut']]);
        if ($commande->livraison && !empty($data['statut_livraison'])) {
            $commande->livraison->update(['statut' => $data['statut_livraison']]);
        }

        return back()->with('admin', 'Commande mise à jour.');
    }

    public function ajouterFerme(Request $request)
    {
        $this->verifierAdmin();
        Ferme::create($this->validerFerme($request));

        return back()->with('admin', 'Ferme ajoutée.');
    }

    public function modifierFerme(Request $request, Ferme $ferme)
    {
        $this->verifierAdmin();
        $ferme->update($this->validerFerme($request));

        return back()->with('admin', 'Ferme modifiée.');
    }

    public function supprimerFerme(Ferme $ferme)
    {
        $this->verifierAdmin();

        // Supprimer une ferme avec des produits effacerait aussi ces produits.
        if ($ferme->produits()->exists()) {
            return back()->with('admin', 'Impossible : cette ferme a encore des produits.');
        }
        $ferme->delete();

        return back()->with('admin', 'Ferme supprimée.');
    }

    public function produit(Request $request, Produit $produit)
    {
        $this->verifierAdmin();
        $produit->update($request->validate([
            'prix' => 'required|numeric|min:0|max:999999',
            'stock' => 'required|integer|min:0',
        ]));

        return back()->with('admin', 'Produit modifié.');
    }

    private function validerFerme(Request $request): array
    {
        return $request->validate([
            'nom_ferme' => 'required|string|max:255',
            'localisation' => 'required|string|max:255',
            'superficie' => 'nullable|numeric|min:0|max:999999',
            'certification_bio' => 'nullable|string|max:255',
            'id_agriculteur' => 'required|exists:agriculteurs,id_agriculteur',
        ]);
    }
}