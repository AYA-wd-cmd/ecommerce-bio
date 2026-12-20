<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }

    public function register(Request $r)
    {
        $data = $r->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|min:6|confirmed',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
        ]);

        $client = Client::create([
            'nom' => $data['nom'], 'prenom' => $data['prenom'], 'email' => $data['email'],
            'mot_de_passe' => Hash::make($data['password']),
            'telephone' => $data['telephone'] ?? null, 'adresse' => $data['adresse'] ?? null,
        ]);

        Auth::login($client);
        return redirect()->route('accueil')->with('succes', 'Bienvenue ' . $client->prenom . ' !');
    }

    public function showLogin() { return view('auth.login'); }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($cred, $r->boolean('remember'))) {
            $r->session()->regenerate();
            return redirect()->intended(route('accueil'))->with('succes', 'Connexion réussie.');
        }
        return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->onlyInput('email');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('accueil');
    }
}
