<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agriculteurs', function (Blueprint $t) {
            $t->id('id_agriculteur');
            $t->string('nom');
            $t->string('prenom');
            $t->string('telephone')->nullable();
            $t->string('email')->nullable();
            $t->string('adresse')->nullable();
            $t->timestamps();
        });

        Schema::create('fermes', function (Blueprint $t) {
            $t->id('id_ferme');
            $t->string('nom_ferme');
            $t->string('localisation');
            $t->decimal('superficie', 8, 2)->nullable();
            $t->string('certification_bio')->nullable();
            $t->foreignId('id_agriculteur')->constrained('agriculteurs', 'id_agriculteur')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id('id_categorie');
            $t->string('nom_categorie');
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('produits', function (Blueprint $t) {
            $t->id('id_produit');
            $t->string('nom_produit');
            $t->text('description')->nullable();
            $t->decimal('prix', 8, 2);
            $t->string('unite')->default('kg');
            $t->unsignedInteger('stock')->default(0);
            $t->string('image')->nullable();
            $t->foreignId('id_ferme')->constrained('fermes', 'id_ferme')->cascadeOnDelete();
            $t->foreignId('id_categorie')->constrained('categories', 'id_categorie')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id('id_client');
            $t->string('nom');
            $t->string('prenom');
            $t->string('email')->unique();
            $t->string('mot_de_passe');
            $t->string('telephone')->nullable();
            $t->string('adresse')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('paniers', function (Blueprint $t) {
            $t->id('id_panier');
            $t->timestamp('date_creation')->useCurrent();
            $t->string('statut')->default('actif');
            $t->foreignId('id_client')->constrained('clients', 'id_client')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('detail_paniers', function (Blueprint $t) {
            $t->id('id_detail_panier');
            $t->unsignedInteger('quantite');
            $t->foreignId('id_panier')->constrained('paniers', 'id_panier')->cascadeOnDelete();
            $t->foreignId('id_produit')->constrained('produits', 'id_produit')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('commandes', function (Blueprint $t) {
            $t->id('id_commande');
            $t->timestamp('date_commande')->useCurrent();
            $t->decimal('montant_total', 10, 2);
            $t->string('statut')->default('en attente');
            $t->foreignId('id_client')->constrained('clients', 'id_client')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('detail_commandes', function (Blueprint $t) {
            $t->id('id_detail_commande');
            $t->unsignedInteger('quantite');
            $t->decimal('prix_unitaire', 8, 2);
            $t->foreignId('id_commande')->constrained('commandes', 'id_commande')->cascadeOnDelete();
            $t->foreignId('id_produit')->constrained('produits', 'id_produit')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('livraisons', function (Blueprint $t) {
            $t->id('id_livraison');
            $t->string('adresse_livraison');
            $t->date('date_livraison')->nullable();
            $t->string('statut')->default('en préparation');
            $t->foreignId('id_commande')->constrained('commandes', 'id_commande')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('paiements', function (Blueprint $t) {
            $t->id('id_paiement');
            $t->decimal('montant', 10, 2);
            $t->string('mode_paiement');
            $t->timestamp('date_paiement')->useCurrent();
            $t->string('statut')->default('en attente');
            $t->foreignId('id_commande')->constrained('commandes', 'id_commande')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('avis', function (Blueprint $t) {
            $t->id('id_avis');
            $t->unsignedTinyInteger('note');
            $t->text('commentaire')->nullable();
            $t->timestamp('date_avis')->useCurrent();
            $t->foreignId('id_client')->constrained('clients', 'id_client')->cascadeOnDelete();
            $t->foreignId('id_produit')->constrained('produits', 'id_produit')->cascadeOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['avis','paiements','livraisons','detail_commandes','commandes','detail_paniers','paniers','clients','produits','categories','fermes','agriculteurs'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};