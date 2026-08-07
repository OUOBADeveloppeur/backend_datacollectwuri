<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Centre extends Model
{
    use HasFactory;

    protected $table = 'centres';

    protected $fillable = [
        'nom_collecteur',
        'date_collecte',
        'user_id',
        'nom_centre',
        'region_id',
        'province_id',
        'commune_id',
        'quartier',
        'gps_latitude',
        'gps_longitude',
        'gps_altitude',
        'gps_precision',
        'voies_acces_praticables',
        'type_batiment',
        'nombre_pieces',
        'nombre_bureaux_par_piece',
        'superficie_approximative',
        'capacite_accueil',
        'ouvertures_securisees',
        'presence_vigile',
        'conservation_materiel_nuit',
        'espace_exterieur_disponible',
        'toilettes_disponibles',
        'electricite_sonabel',
        'reseau_resina_interconnecte',
        'internet_moov_down',
        'internet_moov_up',
        'internet_orange_down',
        'internet_orange_up',
        'internet_telecel_down',
        'internet_telecel_up',
        'groupes_specifiques',
        'langues_locales_dominantes',
        'observations_particulieres',
        'chemin_photo_centre',
        'chemin_photo_centre2',
        'est_synchronise',
        'synchronise_le',
    ];

    protected $casts = [
        'groupes_specifiques'   => 'array',
        'est_synchronise'       => 'boolean',
        'synchronise_le'        => 'datetime',
        'date_collecte'         => 'datetime',
        'gps_latitude'          => 'float',
        'gps_longitude'         => 'float',
        'gps_altitude'          => 'float',
        'gps_precision'         => 'float',
        'superficie_approximative' => 'float',
        'internet_moov_down'    => 'float',
        'internet_moov_up'      => 'float',
        'internet_orange_down'  => 'float',
        'internet_orange_up'    => 'float',
        'internet_telecel_down' => 'float',
        'internet_telecel_up'   => 'float',
    ];

    /**
     * L'utilisateur (agent) qui a créé ce centre.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mappe les champs camelCase (mobile Flutter) vers snake_case en français (DB).
     * Utilisé dans syncFromMobile().
     */
    public static function fromCamelCase(array $data): array
    {
        $map = [
            'collectorName'         => 'nom_collecteur',
            'collectionDate'        => 'date_collecte',
            'centerName'            => 'nom_centre',
            'regionId'              => 'region_id',
            'provinceId'            => 'province_id',
            'communeId'             => 'commune_id',
            'neighborhood'          => 'quartier',
            'gpsLatitude'           => 'gps_latitude',
            'gpsLongitude'          => 'gps_longitude',
            'gpsAltitude'           => 'gps_altitude',
            'gpsPrecision'          => 'gps_precision',
            'accessRoadsPracticable'=> 'voies_acces_praticables',
            'buildingType'          => 'type_batiment',
            'roomCount'             => 'nombre_pieces',
            'officeCountPerRoom'    => 'nombre_bureaux_par_piece',
            'approximateArea'       => 'superficie_approximative',
            'seatingCapacity'       => 'capacite_accueil',
            'secureOpenings'        => 'ouvertures_securisees',
            'guardSecurity'         => 'presence_vigile',
            'keepEquipmentAtNight'  => 'conservation_materiel_nuit',
            'outdoorSpaceAvailable' => 'espace_exterieur_disponible',
            'toiletsAvailable'      => 'toilettes_disponibles',
            'electricitySonabel'    => 'electricite_sonabel',
            'resinaInterconnected'  => 'reseau_resina_interconnecte',
            'internetMoovDown'      => 'internet_moov_down',
            'internetMoovUp'        => 'internet_moov_up',
            'internetOrangeDown'    => 'internet_orange_down',
            'internetOrangeUp'      => 'internet_orange_up',
            'internetTelecelDown'   => 'internet_telecel_down',
            'internetTelecelUp'     => 'internet_telecel_up',
            'specificGroups'        => 'groupes_specifiques',
            'dominantLocalLanguages'=> 'langues_locales_dominantes',
            'specialObservations'   => 'observations_particulieres',
            'centerPhotoPath'       => 'chemin_photo_centre',
            'centerPhoto2Path'      => 'chemin_photo_centre2',
            'centerPhotoBase64'     => 'center_photo_base64',
            'centerPhoto2Base64'    => 'center_photo2_base64',
            'isSynced'              => 'est_synchronise',
        ];

        $result = [];
        foreach ($data as $key => $value) {
            $snakeKey = $map[$key] ?? $key;
            $result[$snakeKey] = $value;
        }
        return $result;
    }
}
