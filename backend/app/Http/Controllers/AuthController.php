<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    // ==========================
    // REGISTER
    // ==========================
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed' // password_confirmation attendu
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Générer le token JWT pour le nouvel utilisateur
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer'
        ], 201);
    }

    // ==========================
    // LOGIN
    // ==========================
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }

    // ==========================
    // USER CONNECTÉ (PROFIL)
    // ==========================
    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    // ==========================
    // LOGOUT
    // ==========================
    public function logout(Request $request)
    {
        auth('api')->logout();
        return response()->json(['message' => 'Déconnecté']);
    }
}
