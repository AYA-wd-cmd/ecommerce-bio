@extends('layouts.app')
@section('titre', 'Accueil')
@section('contenu')
<div class="hero text-center mb-4 px-3">
    <h1 class="display-5 fw-bold">Les produits bio, directement des fermes 🥕</h1>
    <p class="lead">Frais, de saison et certifiés bio, livrés chez vous.</p>
    <a href="{{ route('produits.index') }}" class="btn btn-bio btn-lg">Découvrir le catalogue</a>
</div>

<h2 class="titre-section">Nos catégories</h2>
<div class="row mb-3">
    @foreach($categories as $c)
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('produits.index', ['categorie' => $c->id_categorie]) }}" class="text-decoration-none">
                <div class="card carte-produit text-center p-3"><h5 class="text-success mb-1">{{ $c->nom_categorie }}</h5><small class="text-muted">{{ $c->description }}</small></div>
            </a>
        </div>
    @endforeach
</div>

<h2 class="titre-section">Nouveautés</h2>
<div class="row">@foreach($produits as $p) @include('partials.carte-produit', ['p' => $p]) @endforeach</div>

<h2 class="titre-section">Nos fermes partenaires</h2>
<div class="row">
    @foreach($fermes as $f)
        <div class="col-md-4 mb-3">
            <div class="card carte-produit p-3">
                <h5 class="text-success">🏡 {{ $f->nom_ferme }}</h5>
                <p class="mb-1">📍 {{ $f->localisation }} - {{ $f->superficie }} ha</p>
                <p class="mb-1">👨‍🌾 {{ $f->agriculteur->prenom }} {{ $f->agriculteur->nom }}</p>
                <span class="badge bg-warning text-dark align-self-start">Certifié {{ $f->certification_bio }}</span>
                <a class="mt-2" href="{{ route('produits.index', ['ferme' => $f->id_ferme]) }}">Voir ses produits</a>
            </div>
        </div>
    @endforeach
</div>
@endsection