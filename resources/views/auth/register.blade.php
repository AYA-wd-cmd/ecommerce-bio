@extends('layouts.app')
@section('titre', 'Inscription')
@section('contenu')
<div class="row justify-content-center"><div class="col-md-6">
    <form action="{{ route('register') }}" method="POST" class="card p-4">@csrf
        <h3 class="text-success mb-3">Créer un compte</h3>
        <div class="row">
            <div class="col-6 mb-3"><input name="nom" class="form-control" placeholder="Nom" value="{{ old('nom') }}" required></div>
            <div class="col-6 mb-3"><input name="prenom" class="form-control" placeholder="Prénom" value="{{ old('prenom') }}" required></div>
        </div>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" value="{{ old('email') }}" required>
        <input name="telephone" class="form-control mb-3" placeholder="Téléphone" value="{{ old('telephone') }}">
        <input name="adresse" class="form-control mb-3" placeholder="Adresse" value="{{ old('adresse') }}">
        <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe (6 caractères min.)" required>
        <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirmer le mot de passe" required>
        <button class="btn btn-success w-100">S'inscrire</button>
    </form>
</div></div>
@endsection