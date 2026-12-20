@extends('layouts.app')
@section('titre', 'Finaliser la commande')
@section('contenu')
<h2 class="titre-section">Finaliser ma commande</h2>
<div class="row">
    <div class="col-md-7 mb-3">
        <form action="{{ route('commandes.store') }}" method="POST" class="card p-4">@csrf
            <h5 class="text-success mb-3">Vos coordonnées</h5>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" value="{{ old('nom', Auth::user()->nom) }}" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control" value="{{ old('prenom', Auth::user()->prenom) }}" required>
                </div>
            </div>
            <label class="form-label">Téléphone</label>
            <input type="text" name="telephone" class="form-control mb-3" value="{{ old('telephone', Auth::user()->telephone) }}" required>

            <label class="form-label">Adresse de livraison</label>
            <input type="text" name="adresse_livraison" class="form-control mb-3" value="{{ old('adresse_livraison', Auth::user()->adresse) }}" required>

            <label class="form-label">Mode de paiement</label>
            <select name="mode_paiement" class="form-select mb-3" required>
                <option value="livraison">Paiement à la livraison</option>
                <option value="carte">Carte bancaire</option>
                <option value="virement">Virement</option>
            </select>
            <button class="btn btn-bio btn-lg">Passer la commande</button>
        </form>
    </div>
    <div class="col-md-5">
        <div class="card p-3">
            <h5>Récapitulatif</h5>
            @foreach($panier->details as $d)
                <div class="d-flex justify-content-between"><span>{{ $d->produit->nom_produit }} x{{ $d->quantite }}</span><span>{{ number_format($d->quantite * $d->produit->prix, 2) }} DH</span></div>
            @endforeach
            <hr><div class="d-flex justify-content-between prix"><span>Total</span><span>{{ number_format($total, 2) }} DH</span></div>
        </div>
    </div>
</div>
@endsection