<div class="col-6 col-md-4 col-lg-3 mb-4">
    <div class="card h-100 carte-produit">
        <img src="{{ $p->image_url }}" class="card-img-top" alt="{{ $p->nom_produit }}" style="height:200px; object-fit:cover;">
        <div class="card-body">
            <span class="badge bg-success">{{ $p->categorie->nom_categorie }}</span>
            <h5 class="card-title mt-2">{{ $p->nom_produit }}</h5>
            <p class="text-muted small mb-1">🌱 {{ $p->ferme->nom_ferme }}</p>
            <p class="prix mb-0">{{ number_format($p->prix, 2) }} DH / {{ $p->unite }}</p>
        </div>
        <div class="card-footer bg-transparent border-0">
            <a href="{{ route('produits.show', $p) }}" class="btn btn-outline-success w-100">Voir le produit</a>
        </div>
    </div>
</div>