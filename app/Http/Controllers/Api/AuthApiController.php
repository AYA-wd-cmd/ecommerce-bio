<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function connexion(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $client = Client::where('email', $data['email'])->first();

        if (!$client || !Hash::check($data['password'], $client->mot_de_passe)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect.'], 401);
        }

        return response()->json(['token' => $client->createToken('api')->plainTextToken]);
    }
}