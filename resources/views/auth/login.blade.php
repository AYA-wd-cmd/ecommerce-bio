@extends('layouts.app')
@section('titre', 'Connexion')
@section('contenu')
<div class="row justify-content-center"><div class="col-md-5">
    <form action="{{ route('login') }}" method="POST" class="card p-4">@csrf
        <h3 class="text-success mb-3">Connexion</h3>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
        <div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="r"><label for="r" class="form-check-label">Se souvenir de moi</label></div>
        <button class="btn btn-success w-100">Se connecter</button>
        <small class="mt-3">Pas de compte ? <a href="{{ route('register') }}">Inscrivez-vous</a></small>
    </form>
</div></div>
@endsection