@extends('layouts.app')
@section('titre', 'Mon panier')
@section('contenu')
<h2 class="titre-section">🛒 Mon panier</h2>
@if($panier->details->isEmpty())
    <div class="alert alert-info">Votre panier est vide. <a href="{{ route('produits.index') }}">Voir le catalogue</a></div>
@else
<div class="table-responsive">
<table class="table table-bordered bg-white align-middle">
    <thead class="table-success"><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Sous-total</th><th></th></tr></thead>
    <tbody>
    @foreach($panier->details as $d)
        <tr>
            <td>{{ $d->produit->nom_produit }}</td>
            <td>{{ number_format($d->produit->prix, 2) }} DH</td>
            <td>
                <form action="{{ route('panier.modifier', $d) }}" method="POST" class="d-flex gap-1">@csrf @method('PATCH')
                    <input type="number" name="quantite" value="{{ $d->quantite }}" min="1" max="{{ $d->produit->stock }}" class="form-control form-control-sm" style="width:80px">
                    <button class="btn btn-sm btn-outline-success">OK</button>
                </form>
            </td>
            <td>{{ number_format($d->quantite * $d->produit->prix, 2) }} DH</td>
            <td>
                <form action="{{ route('panier.supprimer', $d) }}" method="POST" data-confirm="Retirer ce produit ?">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">🗑</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th colspan="2" class="prix">{{ number_format($total, 2) }} DH</th></tr></tfoot>
</table>
</div>
<a href="{{ route('commandes.checkout') }}" class="btn btn-bio btn-lg">Passer la commande</a>
@endif
@endsection