<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    /**
     * GET /api/stats/admin
     * Statistiques globales pour le dashboard administrateur.
     */
    public function admin(): JsonResponse
    {
        $centres = Centre::all();

        $total        = $centres->count();
        $synced       = $centres->where('est_synchronise', true)->count();
        $unsynced     = $total - $synced;
        $syncRate     = $total > 0 ? round(($synced / $total) * 100) : 0;

        // Répartition par région
        $centresByRegion = $centres->groupBy('region_id')->map(function ($group, $regionId) {
            return [
                'regionId'   => (int) $regionId,
                'regionName' => $this->getRegionName((int) $regionId),
                'count'      => $group->count(),
            ];
        })->sortBy('regionName')->values();

        // Agents actifs (inscrits en base de données)
        $activeAgentsCount = \App\Models\User::where('role', 'AGENT')->count();

        // Distribution par type de bâtiment
        $buildingTypeDistribution = $centres->groupBy('type_batiment')->map(function ($group, $type) {
            return ['type' => $type, 'count' => $group->count()];
        })->sortBy('type')->values();

        // Timeline des collectes (par mois)
        $collectionTimeline = $centres->groupBy(function ($centre) {
            return $centre->date_collecte?->format('Y-m') ?? 'Inconnu';
        })->map(function ($group, $date) {
            return ['date' => $date, 'count' => $group->count()];
        })->sortKeys()->values();

        // Statistiques équipements
        $equipmentFields = [
            ['key' => 'electricite_sonabel',         'label' => 'Électricité'],
            ['key' => 'toilettes_disponibles',       'label' => 'Toilettes'],
            ['key' => 'presence_vigile',             'label' => 'Gardiennage'],
            ['key' => 'ouvertures_securisees',       'label' => 'Ouvertures sécurisées'],
            ['key' => 'espace_exterieur_disponible', 'label' => 'Espace extérieur'],
            ['key' => 'reseau_resina_interconnecte', 'label' => 'RESINA'],
        ];

        $equipmentStats = array_map(function ($field) use ($centres, $total) {
            $oui = $centres->where($field['key'], 'Oui')->count();
            return ['label' => $field['label'], 'oui' => $oui, 'non' => $total - $oui];
        }, $equipmentFields);

        return response()->json([
            'totalCentres'            => $total,
            'syncedCentres'           => $synced,
            'unsyncedCentres'         => $unsynced,
            'syncRate'                => $syncRate,
            'centresByRegion'         => $centresByRegion,
            'activeAgentsCount'       => $activeAgentsCount,
            'buildingTypeDistribution'=> $buildingTypeDistribution,
            'collectionTimeline'      => $collectionTimeline,
            'equipmentStats'          => $equipmentStats,
        ]);
    }

    /**
     * GET /api/stats/agent
     * Statistiques restreintes pour le dashboard d'un agent.
     */
    public function agent(Request $request): JsonResponse
    {
        $user    = $request->user();
        $centres = Centre::where('user_id', $user->id)->get();

        $total   = $centres->count();
        $synced  = $centres->where('est_synchronise', true)->count();
        $unsynced = $total - $synced;

        return response()->json([
            'total'   => $total,
            'synced'  => $synced,
            'unsynced'=> $unsynced,
        ]);
    }

    /**
     * Retourne le nom d'une région par son ID (correspondance avec geo-data.ts).
     */
    private function getRegionName(int $id): string
    {
        $region = \App\Models\Region::find($id);
        return $region ? $region->name : 'Inconnue';
    }
}
