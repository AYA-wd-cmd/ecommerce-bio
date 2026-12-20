@extends('layouts.app')
@section('titre', 'Commande #' . $commande->id_commande)
@section('contenu')
<h2 class="titre-section">Commande #{{ $commande->id_commande }}</h2>
<div class="row">
    <div class="col-md-8">
        <table class="table bg-white table-bordered">
            <thead class="table-success"><tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Total</th></tr></thead>
            <tbody>@foreach($commande->details as $d)
                <tr><td>{{ $d->produit->nom_produit }}</td><td>{{ number_format($d->prix_unitaire, 2) }} DH</td><td>{{ $d->quantite }}</td><td>{{ number_format($d->quantite * $d->prix_unitaire, 2) }} DH</td></tr>
            @endforeach</tbody>
            <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="prix">{{ number_format($commande->montant_total, 2) }} DH</th></tr></tfoot>
        </table>
    </div>
    <div class="col-md-4">
        <div class="card p-3 mb-3"><h5>🚚 Livraison</h5>
            <p class="mb-1">{{ $commande->livraison->adresse_livraison }}</p>
            <p class="mb-1">Prévue le : {{ \Carbon\Carbon::parse($commande->livraison->date_livraison)->format('d/m/Y') }}</p>
            <span class="badge bg-info text-dark">{{ $commande->livraison->statut }}</span></div>
        <div class="card p-3"><h5>💳 Paiement</h5>
            <p class="mb-1">Mode : {{ $commande->paiement->mode_paiement }}</p>
            <p class="mb-1">Montant : {{ number_format($commande->paiement->montant, 2) }} DH</p>
            <span class="badge bg-warning text-dark">{{ $commande->paiement->statut }}</span></div>
    </div>
</div>
@endsection