@extends('layouts.app')
@section('titre', $produit->nom_produit)
@section('contenu')
<p class="mb-3"><a href="{{ route('produits.index') }}" class="text-success">← Retour au catalogue</a></p>

<div class="row">
    <div class="col-md-5 mb-3">
        <img src="{{ $produit->image_url }}" class="img-produit rounded-4 shadow" alt="{{ $produit->nom_produit }}">
    </div>
    <div class="col-md-7">
        <span class="badge bg-success">{{ $produit->categorie->nom_categorie }}</span>
        <h1 class="text-success mt-2">{{ $produit->nom_produit }}</h1>
        <p class="prix fs-4">{{ number_format($produit->prix, 2) }} DH / {{ $produit->unite }}</p>
        <p>🏡 <strong>{{ $produit->ferme->nom_ferme }}</strong> ({{ $produit->ferme->localisation }}) - 👨‍🌾 {{ $produit->ferme->agriculteur->prenom }} {{ $produit->ferme->agriculteur->nom }}</p>
        <p>Certification : <span class="badge bg-warning text-dark">{{ $produit->ferme->certification_bio }}</span></p>
        <p>Stock disponible : <strong>{{ $produit->stock }}</strong> {{ $produit->unite }}</p>

        @if($produit->stock > 0)
            <form action="{{ route('panier.ajouter', $produit) }}" method="POST" class="row g-2 align-items-end">@csrf
                <div class="col-4">
                    <label class="form-label">Quantité</label>
                    <input type="number" name="quantite" id="quantite" value="1" min="1" max="{{ $produit->stock }}" data-prix="{{ $produit->prix }}" class="form-control">
                </div>
                <div class="col-8 d-flex gap-2">
                    <button class="btn btn-bio flex-fill">🛒 Ajouter au panier - <span id="sous-total">{{ number_format($produit->prix, 2) }}</span> DH</button>
                    <button name="acheter" value="1" class="btn btn-success flex-fill">Acheter maintenant</button>
                </div>
            </form>
            @guest
                <small class="text-muted d-block mt-2">Vous devrez vous connecter ou créer un compte gratuit pour finaliser votre achat.</small>
            @endguest
        @else
            <div class="alert alert-warning">Produit en rupture de stock.</div>
        @endif
    </div>
</div>

<h3 class="titre-section">Tout savoir sur ce produit</h3>
@forelse($produit->sections as $s)
    <div class="section-info">
        <h5>{{ $s['titre'] }}</h5>
        <p class="mb-0">{{ $s['texte'] }}</p>
    </div>
@empty
    <p>{{ $produit->description }}</p>
@endforelse

<h3 class="titre-section">Avis des clients</h3>
@forelse($produit->avis as $a)
    <div class="card mb-2 p-3">
        <div class="etoiles">{{ str_repeat('★', $a->note) }}{{ str_repeat('☆', 5 - $a->note) }}</div>
        <strong>{{ $a->client->prenom }} {{ $a->client->nom }}</strong>
        <p class="mb-0">{{ $a->commentaire }}</p>
    </div>
@empty
    <p class="text-muted">Pas encore d'avis.</p>
@endforelse

@auth
<form action="{{ route('avis.store', $produit) }}" method="POST" class="card p-3 mt-3">@csrf
    <h5>Laisser un avis</h5>
    <select name="note" class="form-select mb-2" required>
        <option value="">Note</option>@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor
    </select>
    <textarea name="commentaire" class="form-control mb-2" rows="2" placeholder="Votre commentaire"></textarea>
    <button class="btn btn-success">Envoyer</button>
</form>
@endauth
@endsection