<?php

use App\Http\Controllers\{AuthController, AvisController, CommandeController, PanierController, ProduitController};
use Illuminate\Support\Facades\Route;

Route::get('/', [ProduitController::class, 'accueil'])->name('accueil');
Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
Route::get('/produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');
Route::post('/panier/ajouter/{produit}', [PanierController::class, 'ajouter'])->name('panier.ajouter');

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register']);
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

    Route::get('/panier', [PanierController::class, 'show'])->name('panier.show');
    Route::patch('/panier/{detail}', [PanierController::class, 'modifier'])->name('panier.modifier');
    Route::delete('/panier/{detail}', [PanierController::class, 'supprimer'])->name('panier.supprimer');

    Route::get('/commander', [CommandeController::class, 'checkout'])->name('commandes.checkout');
    Route::post('/commander', [CommandeController::class, 'store'])->name('commandes.store');

    Route::get('/commande/{commande}/paiement-carte', [CommandeController::class, 'paiementCarte'])->name('commandes.carte');
    Route::post('/commande/{commande}/paiement-carte', [CommandeController::class, 'payerCarte'])->name('commandes.carte.payer');
    Route::get('/commande/{commande}/virement', [CommandeController::class, 'virement'])->name('commandes.virement');
    Route::get('/commande/confirmation/{commande}', [CommandeController::class, 'confirmation'])->name('commandes.confirmation');

    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::get('/mes-commandes/{commande}', [CommandeController::class, 'show'])->name('commandes.show');

    Route::post('/produits/{produit}/avis', [AvisController::class, 'store'])->name('avis.store');
});