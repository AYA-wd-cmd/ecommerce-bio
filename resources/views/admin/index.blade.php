@extends('layouts.app')
@section('titre', 'Administration')
@section('contenu')
<h1 class="h3 mb-3">Administration</h1>
@if (session('admin'))
    <div class="alert alert-info">{{ session('admin') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<h2 class="h5 mt-4">Commandes et livraisons</h2>
@foreach ($commandes as $c)
    <form method="POST" action="{{ route('admin.commandes', $c) }}" class="row g-2 mb-2 align-items-center">
        @csrf @method('PATCH')
        <div class="col-md-4">#{{ $c->id_commande }} - {{ $c->client->prenom }} {{ $c->client->nom }} - {{ $c->montant_total }} DH</div>
        <div class="col-md-3">
            <select name="statut" class="form-select" aria-label="Statut de la commande">
                @foreach (['en attente de paiement', 'confirmée', 'annulée'] as $s)
                    <option @selected($c->statut === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="statut_livraison" class="form-select" aria-label="Statut de la livraison">
                @foreach (['en attente de paiement', 'en préparation', 'expédiée', 'livrée'] as $s)
                    <option @selected($c->livraison?->statut === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-success w-100">Enregistrer</button></div>
    </form>
@endforeach
@if ($commandes->previousPageUrl())<a href="{{ $commandes->previousPageUrl() }}">Précédent</a>@endif
@if ($commandes->nextPageUrl())<a href="{{ $commandes->nextPageUrl() }}">Suivant</a>@endif

<h2 class="h5 mt-4">Fermes</h2>
@foreach ($fermes->concat([new \App\Models\Ferme]) as $f)
    <form method="POST" action="{{ $f->exists ? route('admin.fermes.modifier', $f) : route('admin.fermes.ajouter') }}" class="row g-2 mb-2">
        @csrf
        @if ($f->exists) @method('PUT') @endif
        <div class="col-md-2"><input name="nom_ferme" value="{{ $f->nom_ferme }}" placeholder="Nouvelle ferme" class="form-control" required></div>
        <div class="col-md-2"><input name="localisation" value="{{ $f->localisation }}" placeholder="Localisation" class="form-control" required></div>
        <div class="col-md-1"><input name="superficie" value="{{ $f->superficie }}" placeholder="ha" type="number" step="0.01" min="0" class="form-control"></div>
        <div class="col-md-2"><input name="certification_bio" value="{{ $f->certification_bio }}" placeholder="Certification" class="form-control"></div>
        <div class="col-md-2">
            <select name="id_agriculteur" class="form-select" aria-label="Agriculteur">
                @foreach ($agriculteurs as $a)
                    <option value="{{ $a->id_agriculteur }}" @selected($f->id_agriculteur == $a->id_agriculteur)>{{ $a->prenom }} {{ $a->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-success">{{ $f->exists ? 'Modifier' : 'Ajouter' }}</button>
            @if ($f->exists && $f->produits_count === 0)
                <button class="btn btn-outline-danger" formaction="{{ route('admin.fermes.supprimer', $f) }}" name="_method" value="DELETE">Supprimer</button>
            @endif
        </div>
    </form>
@endforeach

<h2 class="h5 mt-4">Produits : prix et stock</h2>
@foreach ($produits as $p)
    <form method="POST" action="{{ route('admin.produits', $p) }}" class="row g-2 mb-2 align-items-center">
        @csrf @method('PATCH')
        <div class="col-md-4">{{ $p->nom_produit }}</div>
        <div class="col-5 col-md-3"><input name="prix" type="number" step="0.01" min="0" value="{{ $p->prix }}" class="form-control" aria-label="Prix"></div>
        <div class="col-4 col-md-3"><input name="stock" type="number" min="0" value="{{ $p->stock }}" class="form-control" aria-label="Stock"></div>
        <div class="col-3 col-md-2"><button class="btn btn-success w-100">OK</button></div>
    </form>
@endforeach
@endsection