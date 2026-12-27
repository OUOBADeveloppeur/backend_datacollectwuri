<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CentreController;
use App\Http\Controllers\Api\GeoController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WURI Collecte — API Routes
|--------------------------------------------------------------------------
|
| Toutes les routes commencent par /api (configuré dans bootstrap/app.php)
|
*/

// ── Auth (publique) ──────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    // Pas d'inscription publique : seul un admin crée des comptes (POST /api/users)
    Route::post('login', [AuthController::class, 'login']);
});

// ── Routes protégées par Sanctum ────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);
    });

    // Géographie (accessible à tous les utilisateurs authentifiés)
    Route::get('geo/regions', [GeoController::class, 'regions']);

    // ── Centres ─────────────────────────────────────────────────────────────
    // Sync mobile (Flutter) — authentifié mais ouvert aux agents
    Route::post('centres/sync', [CentreController::class, 'syncFromMobile']);

    // CRUD standard
    Route::get('centres',            [CentreController::class, 'index']);
    Route::post('centres',           [CentreController::class, 'store']);
    Route::get('centres/{centre}',   [CentreController::class, 'show']);
    Route::put('centres/{centre}',   [CentreController::class, 'update']);

    // Admin only
    Route::middleware('role:ADMIN')->group(function () {
        Route::delete('centres/{centre}',      [CentreController::class, 'destroy']);
        Route::patch('centres/{centre}/sync',  [CentreController::class, 'markSynced']);

        // Gestion des utilisateurs
        Route::get('users',          [UserController::class, 'index']);
        Route::post('users',         [UserController::class, 'store']);
        Route::get('users/{user}',   [UserController::class, 'show']);
        Route::put('users/{user}',   [UserController::class, 'update']);
        Route::delete('users/{user}',[UserController::class, 'destroy']);

        // Statistiques admin
        Route::get('stats/admin', [StatsController::class, 'admin']);

        // CRUD Geo (Admin)
        Route::post('geo/regions',                [GeoController::class, 'storeRegion']);
        Route::put('geo/regions/{region}',        [GeoController::class, 'updateRegion']);
        Route::delete('geo/regions/{region}',     [GeoController::class, 'destroyRegion']);

        Route::post('geo/provinces',              [GeoController::class, 'storeProvince']);
        Route::put('geo/provinces/{province}',    [GeoController::class, 'updateProvince']);
        Route::delete('geo/provinces/{province}', [GeoController::class, 'destroyProvince']);

        Route::post('geo/communes',               [GeoController::class, 'storeCommune']);
        Route::put('geo/communes/{commune}',      [GeoController::class, 'updateCommune']);
        Route::delete('geo/communes/{commune}',   [GeoController::class, 'destroyCommune']);
    });

    // Statistiques agent
    Route::get('stats/agent', [StatsController::class, 'agent']);
});
