<?php

namespace Tests\Feature;

use App\Models\Agriculteur;
use App\Models\Categorie;
use App\Models\Client;
use App\Models\Ferme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiProduitTest extends TestCase
{
    use RefreshDatabase;

    private function client(string $email): Client
    {
        return Client::create(['nom' => 'Test', 'prenom' => 'Test', 'email' => $email, 'mot_de_passe' => bcrypt('secret123')]);
    }

    private function token(string $email): string
    {
        return $this->postJson('/api/connexion', ['email' => $email, 'password' => 'secret123'])->json('token');
    }

    public function test_un_visiteur_ne_peut_pas_ajouter_un_produit(): void
    {
        $this->postJson('/api/produits', [])->assertStatus(401);
    }

    public function test_un_client_normal_est_refuse(): void
    {
        config(['admin.email' => 'admin@test.ma']);
        $this->client('client@test.ma');

        $this->withToken($this->token('client@test.ma'))->postJson('/api/produits', [])->assertStatus(403);
    }

    public function test_l_administrateur_peut_ajouter_modifier_et_supprimer(): void
    {
        config(['admin.email' => 'admin@test.ma']);
        $this->client('admin@test.ma');
        $agriculteur = Agriculteur::create(['nom' => 'A', 'prenom' => 'B']);
        $ferme = Ferme::create(['nom_ferme' => 'F', 'localisation' => 'L', 'id_agriculteur' => $agriculteur->getKey()]);
        $categorie = Categorie::create(['nom_categorie' => 'C']);
        $this->withToken($this->token('admin@test.ma'));

        $id = $this->postJson('/api/produits', [
            'nom_produit' => 'Miel', 'prix' => 50, 'stock' => 5,
            'id_ferme' => $ferme->getKey(), 'id_categorie' => $categorie->getKey(),
        ])->assertStatus(201)->json('id_produit');

        $this->putJson("/api/produits/$id", ['prix' => 60])->assertOk();
        $this->deleteJson("/api/produits/$id")->assertNoContent();
    }
}