<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commune;
use App\Models\Province;
use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeoController extends Controller
{
    // =========================================================================
    // LECTURE — endpoints utilisés par Angular ET Flutter
    // =========================================================================

    /**
     * GET /api/geo/regions
     * Retourne la hiérarchie complète : Régions → Provinces → Communes.
     * Compatible avec le format Flutter (assets JSON) et Angular (geo-data.ts).
     */
    public function regions(): JsonResponse
    {
        $regions = Region::with(['provinces.communes'])->orderBy('id')->get();

        $data = $regions->map(fn($r) => [
            'id'        => $r->id,
            'name'      => $r->name,
            'provinces' => $r->provinces->map(fn($p) => [
                'id'        => $p->id,
                'name'      => $p->name,
                'communes'  => $p->communes->map(fn($c) => [
                    'id'   => $c->id,
                    'name' => $c->name,
                ])->values(),
            ])->values(),
        ])->values();

        return response()->json($data);
    }

    /**
     * GET /api/geo/provinces?region_id=1
     * Provinces d'une région (pour les dropdowns dynamiques).
     */
    public function provinces(Request $request): JsonResponse
    {
        $query = Province::orderBy('name');
        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }
        return response()->json($query->get());
    }

    /**
     * GET /api/geo/communes?province_id=101
     * Communes d'une province.
     */
    public function communes(Request $request): JsonResponse
    {
        $query = Commune::orderBy('name');
        if ($request->filled('province_id')) {
            $query->where('province_id', $request->province_id);
        }
        return response()->json($query->get());
    }

    // =========================================================================
    // CRUD RÉGIONS (Admin web)
    // =========================================================================

    public function storeRegion(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id'   => 'required|integer|unique:regions,id',
            'name' => 'required|string|max:100',
        ]);
        $region = Region::create($data);
        return response()->json(['message' => 'Région créée.', 'data' => $region], 201);
    }

    public function updateRegion(Request $request, Region $region): JsonResponse
    {
        $data = $request->validate(['name' => 'required|string|max:100']);
        $region->update($data);
        return response()->json(['message' => 'Région mise à jour.', 'data' => $region]);
    }

    public function destroyRegion(Region $region): JsonResponse
    {
        if ($region->provinces()->exists()) {
            return response()->json(['message' => 'Impossible : cette région contient des provinces.'], 422);
        }
        $region->delete();
        return response()->json(['message' => 'Région supprimée.']);
    }

    // =========================================================================
    // CRUD PROVINCES (Admin web)
    // =========================================================================

    public function storeProvince(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id'        => 'required|integer|unique:provinces,id',
            'region_id' => 'required|integer|exists:regions,id',
            'name'      => 'required|string|max:100',
        ]);
        $province = Province::create($data);
        return response()->json(['message' => 'Province créée.', 'data' => $province], 201);
    }

    public function updateProvince(Request $request, Province $province): JsonResponse
    {
        $data = $request->validate([
            'region_id' => 'sometimes|integer|exists:regions,id',
            'name'      => 'required|string|max:100',
        ]);
        $province->update($data);
        return response()->json(['message' => 'Province mise à jour.', 'data' => $province]);
    }

    public function destroyProvince(Province $province): JsonResponse
    {
        if ($province->communes()->exists()) {
            return response()->json(['message' => 'Impossible : cette province contient des communes.'], 422);
        }
        $province->delete();
        return response()->json(['message' => 'Province supprimée.']);
    }

    // =========================================================================
    // CRUD COMMUNES (Admin web)
    // =========================================================================

    public function storeCommune(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id'          => 'required|integer|unique:communes,id',
            'province_id' => 'required|integer|exists:provinces,id',
            'name'        => 'required|string|max:150',
        ]);
        $commune = Commune::create($data);
        return response()->json(['message' => 'Commune créée.', 'data' => $commune], 201);
    }

    public function updateCommune(Request $request, Commune $commune): JsonResponse
    {
        $data = $request->validate([
            'province_id' => 'sometimes|integer|exists:provinces,id',
            'name'        => 'required|string|max:150',
        ]);
        $commune->update($data);
        return response()->json(['message' => 'Commune mise à jour.', 'data' => $commune]);
    }

    public function destroyCommune(Commune $commune): JsonResponse
    {
        $commune->delete();
        return response()->json(['message' => 'Commune supprimée.']);
    }
}
