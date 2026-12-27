<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CentreResource;
use App\Models\Centre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class CentreController extends Controller
{
    /**
     * GET /api/centres
     * Liste les centres. Un AGENT ne voit que les siens.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        // L'id départage les dates identiques, sinon la pagination est instable
        $query = Centre::with('user')->orderByDesc('date_collecte')->orderByDesc('id');

        if ($user->isAgent()) {
            $query->where('user_id', $user->id);
        }

        // Filtres optionnels
        if ($request->filled('regionId')) {
            $query->where('region_id', $request->regionId);
        }
        if ($request->filled('isSynced')) {
            $query->where('est_synchronise', filter_var($request->isSynced, FILTER_VALIDATE_BOOLEAN));
        }

        return CentreResource::collection($query->paginate(50));
    }

    /**
     * POST /api/centres
     * Crée un nouveau centre depuis le web Angular.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateCentreData($request);
        $validated['user_id'] = $request->user()->id;
        $validated['nom_collecteur'] = $validated['nom_collecteur'] ?? $request->user()->full_name;
        $validated['est_synchronise'] = false;

        $centre = Centre::create($validated);

        return response()->json([
            'message' => 'Centre créé avec succès.',
            'data'    => new CentreResource($centre),
        ], 201);
    }

    /**
     * GET /api/centres/{id}
     */
    public function show(Request $request, Centre $centre): JsonResponse
    {
        $this->authorizeAccess($request, $centre);
        $centre->load('user');
        return response()->json(['data' => new CentreResource($centre)]);
    }

    /**
     * PUT /api/centres/{id}
     */
    public function update(Request $request, Centre $centre): JsonResponse
    {
        $this->authorizeAccess($request, $centre);

        $validated = $this->validateCentreData($request, partial: true);
        $centre->update($validated);

        return response()->json([
            'message' => 'Centre mis à jour.',
            'data'    => new CentreResource($centre->fresh()),
        ]);
    }

    /**
     * DELETE /api/centres/{id}
     * Réservé à l'admin.
     */
    public function destroy(Centre $centre): JsonResponse
    {
        // Supprimer les photos associées
        if ($centre->chemin_photo_centre) {
            Storage::disk('public')->delete($centre->chemin_photo_centre);
        }
        if ($centre->chemin_photo_centre2) {
            Storage::disk('public')->delete($centre->chemin_photo_centre2);
        }

        $centre->delete();

        return response()->json(['message' => 'Centre supprimé avec succès.']);
    }

    /**
     * PATCH /api/centres/{id}/sync
     * Marque manuellement un centre comme synchronisé (admin web).
     */
    public function markSynced(Centre $centre): JsonResponse
    {
        $centre->update([
            'est_synchronise' => true,
            'synchronise_le' => now(),
        ]);

        return response()->json([
            'message' => 'Centre marqué comme synchronisé.',
            'data'    => new CentreResource($centre->fresh()),
        ]);
    }

    /**
     * POST /api/centres/sync
     * Endpoint de synchronisation depuis le mobile Flutter.
     * Accepte un seul centre en camelCase + photos multipart.
     */
    public function syncFromMobile(Request $request): JsonResponse
    {
        $user = $request->user();

        // Convertit les champs camelCase en snake_case
        $rawData = $request->except(['centerPhoto', 'centerPhoto2']);
        $data = Centre::fromCamelCase($rawData);

        // Validation des champs obligatoires
        $required = [
            'nom_collecteur', 'date_collecte', 'nom_centre',
            'region_id', 'province_id', 'commune_id', 'quartier',
            'gps_latitude', 'gps_longitude',
            'voies_acces_praticables', 'type_batiment',
            'nombre_pieces', 'nombre_bureaux_par_piece', 'superficie_approximative', 'capacite_accueil',
            'ouvertures_securisees', 'presence_vigile', 'conservation_materiel_nuit',
            'espace_exterieur_disponible', 'toilettes_disponibles',
            'electricite_sonabel', 'reseau_resina_interconnecte',
            'langues_locales_dominantes',
        ];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                return response()->json([
                    'message' => "Champ manquant : {$field}",
                ], 422);
            }
        }

        // Traitement des groupes_specifiques (peut arriver en JSON string ou array)
        if (isset($data['groupes_specifiques']) && is_string($data['groupes_specifiques'])) {
            $data['groupes_specifiques'] = json_decode($data['groupes_specifiques'], true) ?? [];
        }

        // Upload photo 1 (multipart OU base64)
        if ($request->hasFile('centerPhoto')) {
            $path = $request->file('centerPhoto')->store('centres/photos', 'public');
            $data['chemin_photo_centre'] = $path;
        } elseif (!empty($data['center_photo_base64'])) {
            $imageData = base64_decode($data['center_photo_base64']);
            $filename = 'centres/photos/' . uniqid('photo_') . '.jpg';
            \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $imageData);
            $data['chemin_photo_centre'] = $filename;
            unset($data['center_photo_base64']);
        }

        // Upload photo 2 (multipart OU base64)
        if ($request->hasFile('centerPhoto2')) {
            $path = $request->file('centerPhoto2')->store('centres/photos', 'public');
            $data['chemin_photo_centre2'] = $path;
        } elseif (!empty($data['center_photo2_base64'])) {
            $imageData = base64_decode($data['center_photo2_base64']);
            $filename = 'centres/photos/' . uniqid('photo2_') . '.jpg';
            \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $imageData);
            $data['chemin_photo_centre2'] = $filename;
            unset($data['center_photo2_base64']);
        }

        $data['user_id']   = $user->id;
        $data['est_synchronise'] = true;
        $data['synchronise_le'] = now();

        $centre = Centre::create($data);

        return response()->json([
            'message'  => 'Centre synchronisé avec succès.',
            'serverId' => $centre->id,
            'data'     => new CentreResource($centre),
        ], 201);
    }

    // -------------------------------------------------------------------------
    // Méthodes privées
    // -------------------------------------------------------------------------

    /**
     * Valide les données d'un centre (accepte camelCase ET snake_case).
     */
    private function validateCentreData(Request $request, bool $partial = false): array
    {
        $sometimes = $partial ? 'sometimes|' : '';

        $validated = $request->validate([
            'collectorName'          => $sometimes . 'string|max:200',
            'nom_collecteur'         => $sometimes . 'string|max:200',
            'collectionDate'         => $sometimes . 'date',
            'date_collecte'          => $sometimes . 'date',
            'centerName'             => $sometimes . 'required_without:nom_centre|string|max:200',
            'nom_centre'             => $sometimes . 'string|max:200',
            'regionId'               => $sometimes . 'integer',
            'region_id'              => $sometimes . 'integer',
            'provinceId'             => $sometimes . 'integer',
            'province_id'            => $sometimes . 'integer',
            'communeId'              => $sometimes . 'integer',
            'commune_id'             => $sometimes . 'integer',
            'neighborhood'           => $sometimes . 'string|max:200',
            'quartier'               => $sometimes . 'string|max:200',
            'gpsLatitude'            => $sometimes . 'numeric',
            'gps_latitude'           => $sometimes . 'numeric',
            'gpsLongitude'           => $sometimes . 'numeric',
            'gps_longitude'          => $sometimes . 'numeric',
            'gpsAltitude'            => 'nullable|numeric',
            'gps_altitude'           => 'nullable|numeric',
            'gpsPrecision'           => 'nullable|numeric',
            'gps_precision'          => 'nullable|numeric',
            'accessRoadsPracticable' => $sometimes . 'in:Oui,Non',
            'voies_acces_praticables'=> $sometimes . 'in:Oui,Non',
            'buildingType'           => $sometimes . 'string|max:20',
            'type_batiment'          => $sometimes . 'string|max:20',
            'roomCount'              => $sometimes . 'integer|min:0',
            'nombre_pieces'          => $sometimes . 'integer|min:0',
            'officeCountPerRoom'     => $sometimes . 'integer|min:0',
            'nombre_bureaux_par_piece'=> $sometimes . 'integer|min:0',
            'approximateArea'        => $sometimes . 'numeric|min:0',
            'superficie_approximative'=> $sometimes . 'numeric|min:0',
            'seatingCapacity'        => $sometimes . 'integer|min:0',
            'capacite_accueil'       => $sometimes . 'integer|min:0',
            'secureOpenings'         => $sometimes . 'in:Oui,Non',
            'ouvertures_securisees'  => $sometimes . 'in:Oui,Non',
            'guardSecurity'          => $sometimes . 'in:Oui,Non',
            'presence_vigile'        => $sometimes . 'in:Oui,Non',
            'keepEquipmentAtNight'   => $sometimes . 'in:Oui,Non',
            'conservation_materiel_nuit'=> $sometimes . 'in:Oui,Non',
            'outdoorSpaceAvailable'  => $sometimes . 'in:Oui,Non',
            'espace_exterieur_disponible'=> $sometimes . 'in:Oui,Non',
            'toiletsAvailable'       => $sometimes . 'in:Oui,Non',
            'toilettes_disponibles'  => $sometimes . 'in:Oui,Non',
            'electricitySonabel'     => $sometimes . 'in:Oui,Non',
            'electricite_sonabel'    => $sometimes . 'in:Oui,Non',
            'resinaInterconnected'   => $sometimes . 'in:Oui,Non',
            'reseau_resina_interconnecte'=> $sometimes . 'in:Oui,Non',
            'internetMoovDown'       => 'nullable|numeric',
            'internet_moov_down'     => 'nullable|numeric',
            'internetMoovUp'         => 'nullable|numeric',
            'internet_moov_up'       => 'nullable|numeric',
            'internetOrangeDown'     => 'nullable|numeric',
            'internet_orange_down'   => 'nullable|numeric',
            'internetOrangeUp'       => 'nullable|numeric',
            'internet_orange_up'     => 'nullable|numeric',
            'internetTelecelDown'    => 'nullable|numeric',
            'internet_telecel_down'  => 'nullable|numeric',
            'internetTelecelUp'      => 'nullable|numeric',
            'internet_telecel_up'    => 'nullable|numeric',
            'specificGroups'         => 'nullable|array',
            'groupes_specifiques'    => 'nullable|array',
            'dominantLocalLanguages' => $sometimes . 'string|max:200',
            'langues_locales_dominantes'=> $sometimes . 'string|max:200',
            'specialObservations'    => 'nullable|string',
            'observations_particulieres'=> 'nullable|string',
        ]);

        // Normaliser vers snake_case (fusionne camelCase → snake_case)
        return Centre::fromCamelCase($validated);
    }

    /**
     * Vérifie qu'un agent n'accède qu'à ses propres centres.
     */
    private function authorizeAccess(Request $request, Centre $centre): void
    {
        $user = $request->user();
        if ($user->isAgent() && $centre->user_id !== $user->id) {
            abort(403, 'Accès refusé à ce centre.');
        }
    }
}
