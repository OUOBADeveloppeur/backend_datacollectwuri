<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * GET /api/users
     * Liste tous les agents (admin uniquement).
     */
    public function index(): AnonymousResourceCollection
    {
        $users = User::orderBy('full_name')->get();
        return UserResource::collection($users);
    }

    /**
     * POST /api/users
     * Crée un utilisateur (admin peut choisir le rôle).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'fullName' => 'required|string|max:150',
            'password' => ['required', 'string', Password::defaults()],
            'role'     => 'required|in:ADMIN,AGENT',
            'regionId' => 'nullable|integer',
        ]);

        $user = User::create([
            'username'  => $validated['username'],
            'full_name' => $validated['fullName'],
            'password'  => Hash::make($validated['password']),
            'role'      => $validated['role'],
            'region_id' => $validated['regionId'] ?? null,
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès.',
            'user'    => new UserResource($user),
        ], 201);
    }

    /**
     * GET /api/users/{id}
     */
    public function show(User $user): JsonResponse
    {
        return response()->json(new UserResource($user));
    }

    /**
     * PUT /api/users/{id}
     * Modifie un utilisateur (admin uniquement).
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'username' => 'sometimes|string|max:50|unique:users,username,' . $user->id,
            'fullName' => 'sometimes|string|max:150',
            'password' => ['sometimes', 'string', Password::defaults()],
            'role'     => 'sometimes|in:ADMIN,AGENT',
            'regionId' => 'nullable|integer',
        ]);

        $updateData = [];
        if (isset($validated['username']))  $updateData['username']  = $validated['username'];
        if (isset($validated['fullName']))  $updateData['full_name'] = $validated['fullName'];
        if (isset($validated['password']))  $updateData['password']  = Hash::make($validated['password']);
        if (isset($validated['role']))      $updateData['role']      = $validated['role'];
        if (array_key_exists('regionId', $validated)) $updateData['region_id'] = $validated['regionId'];

        $user->update($updateData);

        // Un nouveau mot de passe ferme les autres sessions ouvertes avec l'ancien
        if (isset($updateData['password'])) {
            $current = $request->user()->currentAccessToken();
            $user->tokens()->where('id', '!=', $current?->id)->delete();
        }

        return response()->json([
            'message' => 'Utilisateur mis à jour.',
            'user'    => new UserResource($user->fresh()),
        ]);
    }

    /**
     * DELETE /api/users/{id}
     * Supprime un utilisateur (admin uniquement).
     */
    public function destroy(User $user): JsonResponse
    {
        // Empêcher l'admin de se supprimer lui-même
        if ($user->id === request()->user()->id) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé avec succès.']);
    }
}
