@extends('layouts.app')
@section('titre', 'Catalogue')
@section('contenu')
<h2 class="titre-section">Catalogue des produits bio</h2>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher un produit..."></div>
    <div class="col-md-3">
        <select name="categorie" class="form-select"><option value="">Toutes les catégories</option>
            @foreach($categories as $c)<option value="{{ $c->id_categorie }}" @selected(request('categorie') == $c->id_categorie)>{{ $c->nom_categorie }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="ferme" class="form-select"><option value="">Toutes les fermes</option>
            @foreach($fermes as $f)<option value="{{ $f->id_ferme }}" @selected(request('ferme') == $f->id_ferme)>{{ $f->nom_ferme }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-success w-100">Filtrer</button></div>
</form>

<div class="row">
    @forelse($produits as $p) @include('partials.carte-produit', ['p' => $p])
    @empty <p class="text-muted">Aucun produit trouvé.</p> @endforelse
</div>
<div class="d-flex justify-content-center">{{ $produits->links() }}</div>
@endsection