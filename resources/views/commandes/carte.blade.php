@extends('layouts.app')
@section('titre', 'Paiement par carte')
@section('contenu')
<h2 class="titre-section">💳 Paiement par carte bancaire</h2>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="alert alert-info">
            Mode démonstration : aucune somme n'est réellement débitée et les données de la carte ne sont pas enregistrées.
            Pour tester, utilisez le numéro <strong>4242 4242 4242 4242</strong>, une date future (ex. <strong>12/30</strong>) et le code <strong>123</strong>.
        </div>

        <form action="{{ route('commandes.carte.payer', $commande) }}" method="POST" class="card p-4" autocomplete="off">@csrf
            <p class="mb-3">Commande n°<strong>{{ $commande->id_commande }}</strong> - Montant à payer :
                <span class="prix">{{ number_format($commande->montant_total, 2) }} DH</span></p>

            <label class="form-label">Nom du titulaire de la carte</label>
            <input type="text" name="titulaire" class="form-control mb-3" value="{{ old('titulaire') }}" placeholder="Comme sur la carte" required>

            <label class="form-label">Numéro de carte</label>
            <input type="text" name="numero_carte" id="numero_carte" class="form-control mb-3" inputmode="numeric" maxlength="23" placeholder="1234 5678 9012 3456" required>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Date d'expiration</label>
                    <input type="text" name="expiration" id="expiration" class="form-control" value="{{ old('expiration') }}" maxlength="5" placeholder="MM/AA" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Code CVV</label>
                    <input type="password" name="cvv" class="form-control" inputmode="numeric" maxlength="4" placeholder="123" required>
                </div>
            </div>

            <button class="btn btn-bio btn-lg">Payer {{ number_format($commande->montant_total, 2) }} DH</button>
            <small class="text-muted mt-3 text-center">🔒 Paiement sécurisé (simulation)</small>
        </form>
    </div>
</div>

<script>
    document.getElementById('numero_carte').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 19).replace(/(.{4})/g, '$1 ').trim();
    });
    document.getElementById('expiration').addEventListener('input', function () {
        let v = this.value.replace(/\D/g, '').slice(0, 4);
        this.value = v.length > 2 ? v.slice(0, 2) + '/' + v.slice(2) : v;
    });
</script>
@endsection