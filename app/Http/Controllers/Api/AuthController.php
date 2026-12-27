<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/auth/login
     * Connexion pour Angular (web) et Flutter (mobile).
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 5 échecs maximum par minute pour un même identifiant et une même adresse
        $limiterKey = 'login:' . Str::lower($request->username) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            return response()->json([
                'message' => 'Trop de tentatives. Réessayez dans ' . RateLimiter::availableIn($limiterKey) . ' secondes.',
            ], 429);
        }

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($limiterKey, 60);
            throw ValidationException::withMessages([
                'username' => ['Identifiant ou mot de passe incorrect.'],
            ]);
        }

        RateLimiter::clear($limiterKey);

        // Révocation des anciens tokens (connexion unique) - DÉSACTIVÉ pour permettre le multi-appareils
        // $user->tokens()->delete();

        $token = $user->createToken('wuri-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => new UserResource($user),
        ]);
    }

    /**
     * POST /api/auth/logout
     * Révoque le token courant.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    /**
     * GET /api/auth/me
     * Retourne l'utilisateur authentifié courant.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json(new UserResource($request->user()));
    }
}
