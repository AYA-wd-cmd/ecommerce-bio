@extends('layouts.app')
@section('titre', 'Commande')
@section('contenu')
@php
    $confirmee = $commande->statut === 'confirmée';
    $mode = $commande->paiement->mode_paiement;
@endphp
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4 text-center">
            @if($confirmee)
                <div style="font-size:60px">✅</div>
                <h2 class="text-success">{{ $mode === 'carte' ? 'Paiement réussi !' : 'Commande confirmée !' }}</h2>
                <p class="lead">Merci {{ Auth::user()->prenom }}, votre commande n°{{ $commande->id_commande }} est confirmée.</p>

                @if($mode === 'carte')
                    <p>Nous avons bien reçu votre paiement de <strong class="prix">{{ number_format($commande->paiement->montant, 2) }} DH</strong> par carte bancaire.</p>
                @elseif($mode === 'virement')
                    <p>Nous avons bien reçu votre virement de <strong class="prix">{{ number_format($commande->paiement->montant, 2) }} DH</strong>.</p>
                @else
                    <p>Vous paierez <strong class="prix">{{ number_format($commande->montant_total, 2) }} DH</strong> au livreur, à la réception.</p>
                @endif

                <div class="alert alert-success">🚚 Votre commande sera livrée dans <strong>24 heures</strong>.</div>
                <p class="mb-1">Adresse de livraison : <strong>{{ $commande->livraison->adresse_livraison }}</strong></p>
            @else
                <div style="font-size:60px">⏳</div>
                <h2 class="text-warning">Commande en attente de paiement</h2>
                <p class="lead">Votre commande n°{{ $commande->id_commande }} sera confirmée dès réception de votre paiement.</p>
                @if($mode === 'virement')
                    <a href="{{ route('commandes.virement', $commande) }}" class="btn btn-bio mb-3">Voir le RIB et les instructions</a>
                @else
                    <a href="{{ route('commandes.carte', $commande) }}" class="btn btn-bio mb-3">Payer par carte</a>
                @endif
            @endif

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('commandes.show', $commande) }}" class="btn btn-bio">Voir le détail</a>
                <a href="{{ route('produits.index') }}" class="btn btn-outline-success">Continuer mes achats</a>
            </div>
        </div>
    </div>
</div>
@endsection