@extends('layouts.app')
@section('titre', 'Mes commandes')
@section('contenu')
<h2 class="titre-section">Mes commandes</h2>
@forelse($commandes as $c)
    <div class="card mb-2 p-3 d-flex flex-row justify-content-between align-items-center">
        <div><strong>Commande #{{ $c->id_commande }}</strong> - {{ $c->date_commande->format('d/m/Y H:i') }}<br>
            <span class="badge bg-success">{{ $c->statut }}</span>
            <span class="badge bg-info text-dark">Livraison : {{ $c->livraison->statut ?? '-' }}</span>
            <span class="badge bg-warning text-dark">Paiement : {{ $c->paiement->statut ?? '-' }}</span></div>
        <div class="text-end"><div class="prix">{{ number_format($c->montant_total, 2) }} DH</div>
            @if($c->statut === 'en attente de paiement' && $c->paiement)
                @if($c->paiement->mode_paiement === 'virement')
                    <a href="{{ route('commandes.virement', $c) }}" class="btn btn-sm btn-bio">Voir le RIB</a>
                @else
                    <a href="{{ route('commandes.carte', $c) }}" class="btn btn-sm btn-bio">Payer</a>
                @endif
            @endif
            <a href="{{ route('commandes.show', $c) }}" class="btn btn-sm btn-outline-success">Détails</a></div>
    </div>
@empty <p class="text-muted">Aucune commande pour le moment.</p> @endforelse
@endsection