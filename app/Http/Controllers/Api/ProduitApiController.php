<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailCommande;
use App\Models\Produit;
use Illuminate\Http\Request;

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

    public function store(Request $request)
    {
        $this->verifierAdmin($request);
        $produit = Produit::create($request->validate($this->regles('required')));

        return response()->json($produit, 201);
    }

    public function update(Request $request, Produit $produit)
    {
        $this->verifierAdmin($request);
        $produit->update($request->validate($this->regles('sometimes|required')));

        return response()->json($produit);
    }

    public function destroy(Request $request, Produit $produit)
    {
        $this->verifierAdmin($request);

        // Supprimer un produit déjà commandé effacerait l'historique des commandes.
        if (DetailCommande::where('id_produit', $produit->id_produit)->exists()) {
            return response()->json(['message' => 'Ce produit figure dans des commandes.'], 409);
        }

        $produit->delete();

        return response()->noContent();
    }

    private function verifierAdmin(Request $request): void
    {
        $admin = config('admin.email');
        abort_unless($admin && $request->user()->email === $admin, 403, 'Réservé à l’administrateur.');
    }

    private function regles(string $presence): array
    {
        return [
            'nom_produit' => "$presence|string|max:255",
            'description' => 'nullable|string',
            'prix' => "$presence|numeric|min:0|max:999999",
            'unite' => 'sometimes|required|string|max:20',
            'stock' => "$presence|integer|min:0",
            'id_ferme' => "$presence|exists:fermes,id_ferme",
            'id_categorie' => "$presence|exists:categories,id_categorie",
        ];
    }
}