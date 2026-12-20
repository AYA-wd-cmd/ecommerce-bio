@extends('layouts.app')
@section('titre', 'Commande confirmée')
@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4 text-center">
            <div style="font-size:60px">✅</div>
            <h2 class="text-success">Commande confirmée !</h2>
            <p class="lead">Merci {{ Auth::user()->prenom }}, votre commande n°{{ $commande->id_commande }} a bien été enregistrée.</p>

            <div class="alert alert-success">🚚 Votre commande sera livrée dans <strong>24 heures</strong>.</div>

            <p class="mb-1">Adresse de livraison : <strong>{{ $commande->livraison->adresse_livraison }}</strong></p>
            <p class="mb-1">Montant total : <strong class="prix">{{ number_format($commande->montant_total, 2) }} DH</strong></p>
            <p>Paiement : {{ $commande->paiement->mode_paiement }} ({{ $commande->paiement->statut }})</p>

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('commandes.show', $commande) }}" class="btn btn-bio">Voir le détail</a>
                <a href="{{ route('produits.index') }}" class="btn btn-outline-success">Continuer mes achats</a>
            </div>
        </div>
    </div>
</div>
@endsection