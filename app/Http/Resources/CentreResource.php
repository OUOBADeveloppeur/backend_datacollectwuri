<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CentreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'collectorName'          => $this->nom_collecteur,
            'collectionDate'         => $this->date_collecte?->toIso8601String(),
            'userId'                 => $this->user_id,
            'syncUserName'           => $this->user ? $this->user->full_name : null,
            'syncUserUsername'       => $this->user ? $this->user->username : null,
            'centerName'             => $this->nom_centre,
            'regionId'               => $this->region_id,
            'provinceId'             => $this->province_id,
            'communeId'              => $this->commune_id,
            'neighborhood'           => $this->quartier,
            'gpsLatitude'            => (float) $this->gps_latitude,
            'gpsLongitude'           => (float) $this->gps_longitude,
            'gpsAltitude'            => (float) $this->gps_altitude,
            'gpsPrecision'           => (float) $this->gps_precision,
            'accessRoadsPracticable' => $this->voies_acces_praticables,
            'buildingType'           => $this->type_batiment,
            'roomCount'              => (int) $this->nombre_pieces,
            'officeCountPerRoom'     => (int) $this->nombre_bureaux_par_piece,
            'approximateArea'        => (float) $this->superficie_approximative,
            'seatingCapacity'        => (int) $this->capacite_accueil,
            'secureOpenings'         => $this->ouvertures_securisees,
            'guardSecurity'          => $this->presence_vigile,
            'keepEquipmentAtNight'   => $this->conservation_materiel_nuit,
            'outdoorSpaceAvailable'  => $this->espace_exterieur_disponible,
            'toiletsAvailable'       => $this->toilettes_disponibles,
            'electricitySonabel'     => $this->electricite_sonabel,
            'resinaInterconnected'   => $this->reseau_resina_interconnecte,
            'internetMoovDown'       => $this->internet_moov_down ? (float) $this->internet_moov_down : null,
            'internetMoovUp'         => $this->internet_moov_up ? (float) $this->internet_moov_up : null,
            'internetOrangeDown'     => $this->internet_orange_down ? (float) $this->internet_orange_down : null,
            'internetOrangeUp'       => $this->internet_orange_up ? (float) $this->internet_orange_up : null,
            'internetTelecelDown'    => $this->internet_telecel_down ? (float) $this->internet_telecel_down : null,
            'internetTelecelUp'      => $this->internet_telecel_up ? (float) $this->internet_telecel_up : null,
            'specificGroups'         => $this->groupes_specifiques ?? [],
            'dominantLocalLanguages' => $this->langues_locales_dominantes,
            'specialObservations'    => $this->observations_particulieres,
            'centerPhotoPath'        => $this->chemin_photo_centre
                ? asset('storage/' . $this->chemin_photo_centre)
                : null,
            'centerPhoto2Path'       => $this->chemin_photo_centre2
                ? asset('storage/' . $this->chemin_photo_centre2)
                : null,
            'isSynced'               => (bool) $this->est_synchronise,
            'syncedAt'               => $this->synchronise_le?->toIso8601String(),
            'createdAt'              => $this->created_at?->toIso8601String(),
            'updatedAt'              => $this->updated_at?->toIso8601String(),
        ];
    }
}
