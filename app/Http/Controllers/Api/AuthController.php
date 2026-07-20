<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/auth/register
     * Crée un compte AGENT (accessible depuis le web Angular).
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'fullName' => 'required|string|max:150',
            'password' => 'required|string|min:6|confirmed',
            'regionId' => 'nullable|integer',
        ]);

        $user = User::create([
            'username'  => $validated['username'],
            'full_name' => $validated['fullName'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'AGENT',
            'region_id' => $validated['regionId'] ?? null,
        ]);

        $token = $user->createToken('wuri-token')->plainTextToken;

        return response()->json([
            'message' => 'Compte créé avec succès.',
            'token'   => $token,
            'user'    => new UserResource($user),
        ], 201);
    }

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

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'username' => ['Identifiant ou mot de passe incorrect.'],
            ]);
        }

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
