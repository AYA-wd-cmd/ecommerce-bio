@extends('layouts.app')
@section('titre', 'Paiement par virement')
@section('contenu')
<h2 class="titre-section">🏦 Paiement par virement bancaire</h2>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <p class="lead">Merci {{ Auth::user()->prenom }}, votre commande n°<strong>{{ $commande->id_commande }}</strong> est enregistrée.</p>
            <p>Veuillez envoyer la somme de <span class="prix">{{ number_format($commande->montant_total, 2) }} DH</span> sur le RIB suivant :</p>

            <div class="section-info">
                <p class="mb-1">Bénéficiaire : <strong>Bio Ferme</strong></p>
                <p class="mb-1">Banque : <strong>Banque Populaire</strong></p>
                <p class="mb-1">RIB : <strong>230 450 0001234567890123 78</strong></p>
                <p class="mb-0">Motif du virement (obligatoire) : <strong>CMD-{{ $commande->id_commande }}</strong></p>
            </div>

            <div class="alert alert-warning">
                ⏳ Quand nous aurons reçu l'argent, nous confirmerons votre commande. Elle sera ensuite livrée dans <strong>24 heures</strong>.
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('commandes.index') }}" class="btn btn-bio">Voir mes commandes</a>
                <a href="{{ route('produits.index') }}" class="btn btn-outline-success">Continuer mes achats</a>
            </div>
        </div>
    </div>
</div>
@endsection