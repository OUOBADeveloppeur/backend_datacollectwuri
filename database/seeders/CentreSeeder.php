<?php

namespace Database\Seeders;

use App\Models\Centre;
use App\Models\User;
use Illuminate\Database\Seeder;

class CentreSeeder extends Seeder
{
    public function run(): void
    {
        // Données de démonstration : jamais sur le serveur
        if (app()->isProduction()) {
            $this->command?->warn('CentreSeeder ignoré en production.');
            return;
        }

        $agent1 = User::where('username', 'agent1')->first();
        $agent2 = User::where('username', 'agent2')->first();
        $agent3 = User::where('username', 'agent3')->first();

        $centres = [
            [
                'nom_collecteur'           => 'Agent de Collecte 1',
                'date_collecte'          => '2024-10-15 08:30:00',
                'user_id'                  => $agent1?->id,
                'nom_centre'              => 'École Primaire de Tampouy',
                'region_id' => 1, 'province_id' => 101, 'commune_id' => 10101, // KADIOGO / Kadiogo / Ouagadougou
                'quartier'             => 'Tampouy',
                'gps_latitude'             => 12.3885, 'gps_longitude' => -1.5371,
                'gps_altitude'             => 305, 'gps_precision' => 4,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Dur',
                'nombre_pieces'               => 6, 'nombre_bureaux_par_piece' => 2,
                'superficie_approximative'         => 250, 'capacite_accueil' => 80,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Oui',
                'conservation_materiel_nuit'  => 'Oui', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Non',
                'internet_moov_down'       => 5.2, 'internet_moov_up' => 1.1,
                'internet_orange_down'     => 8.5, 'internet_orange_up' => 2.3,
                'groupes_specifiques'          => ['Femmes', 'Jeunes'],
                'langues_locales_dominantes' => 'Mooré',
                'observations_particulieres'     => "Centre bien aménagé, proche d'un axe routier principal.",
                'est_synchronise'                => true, 'synchronise_le' => '2024-10-15 09:00:00',
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 1',
                'date_collecte'          => '2024-10-16 10:15:00',
                'user_id'                  => $agent1?->id,
                'nom_centre'              => 'Mairie de Saaba',
                'region_id' => 1, 'province_id' => 101, 'commune_id' => 10103, // KADIOGO / Kadiogo / Saaba
                'quartier'             => 'Saaba Centre',
                'gps_latitude'             => 12.3585, 'gps_longitude' => -1.4671,
                'gps_altitude'             => 298, 'gps_precision' => 3,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Dur',
                'nombre_pieces'               => 4, 'nombre_bureaux_par_piece' => 3,
                'superficie_approximative'         => 180, 'capacite_accueil' => 60,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Oui',
                'conservation_materiel_nuit'  => 'Oui', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Oui',
                'internet_orange_down'     => 12.0, 'internet_orange_up' => 3.5,
                'groupes_specifiques'          => ['Personnes âgées'],
                'langues_locales_dominantes' => 'Mooré, Français',
                'observations_particulieres'     => 'Bâtiment administratif en bon état.',
                'est_synchronise'                => true, 'synchronise_le' => '2024-10-16 11:00:00',
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 2',
                'date_collecte'          => '2024-10-18 09:00:00',
                'user_id'                  => $agent2?->id,
                'nom_centre'              => 'Centre Communautaire de Bama',
                'region_id' => 2, 'province_id' => 201, 'commune_id' => 20107, // GUIRIKO / Houet / Bama
                'quartier'             => 'Bama Secteur 3',
                'gps_latitude'             => 11.3885, 'gps_longitude' => -4.3271,
                'gps_altitude'             => 340, 'gps_precision' => 6,
                'voies_acces_praticables' => 'Non', 'type_batiment' => 'Semi-dur',
                'nombre_pieces'               => 2, 'nombre_bureaux_par_piece' => 1,
                'superficie_approximative'         => 80, 'capacite_accueil' => 25,
                'ouvertures_securisees'          => 'Non', 'presence_vigile' => 'Non',
                'conservation_materiel_nuit'  => 'Non', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Non', 'electricite_sonabel' => 'Non',
                'reseau_resina_interconnecte'    => 'Non',
                'internet_moov_down'       => 2.1, 'internet_moov_up' => 0.5,
                'groupes_specifiques'          => ['PDI', 'Femmes'],
                'langues_locales_dominantes' => 'Dioula',
                'observations_particulieres'     => "Accès difficile en saison des pluies. Pas d'électricité.",
                'est_synchronise'                => false,
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 2',
                'date_collecte'          => '2024-10-20 14:30:00',
                'user_id'                  => $agent2?->id,
                'nom_centre'              => 'Lycée Provincial de Houndé',
                'region_id' => 2, 'province_id' => 203, 'commune_id' => 20301, // GUIRIKO / Tuy / Houndé
                'quartier'             => 'Houndé Centre',
                'gps_latitude'             => 11.4985, 'gps_longitude' => -3.5171,
                'gps_altitude'             => 290, 'gps_precision' => 5,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Dur',
                'nombre_pieces'               => 8, 'nombre_bureaux_par_piece' => 2,
                'superficie_approximative'         => 400, 'capacite_accueil' => 120,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Oui',
                'conservation_materiel_nuit'  => 'Oui', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Non',
                'internet_orange_down'     => 6.0, 'internet_orange_up' => 1.5,
                'internet_telecel_down'    => 3.2, 'internet_telecel_up' => 0.8,
                'groupes_specifiques'          => ['Jeunes', 'Handicapés'],
                'langues_locales_dominantes' => 'Dioula, Bwamu',
                'observations_particulieres'     => 'Grande capacité, idéal pour les opérations de masse.',
                'est_synchronise'                => true, 'synchronise_le' => '2024-10-20 15:00:00',
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 3',
                'date_collecte'          => '2024-11-02 07:45:00',
                'user_id'                  => $agent3?->id,
                'nom_centre'              => 'CSPS de Dédougou',
                'region_id' => 15, 'province_id' => 1501, 'commune_id' => 150101, // BANKUI / Mouhoun / Dédougou
                'quartier'             => 'Dédougou Secteur 5',
                'gps_latitude'             => 12.4585, 'gps_longitude' => -3.4571,
                'gps_altitude'             => 280, 'gps_precision' => 7,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Dur',
                'nombre_pieces'               => 3, 'nombre_bureaux_par_piece' => 2,
                'superficie_approximative'         => 120, 'capacite_accueil' => 35,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Non',
                'conservation_materiel_nuit'  => 'Oui', 'espace_exterieur_disponible' => 'Non',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Non',
                'internet_moov_down'       => 4.5, 'internet_moov_up' => 1.0,
                'groupes_specifiques'          => ['Femmes', 'Personnes âgées'],
                'langues_locales_dominantes' => 'Bwamu, Mooré',
                'observations_particulieres'     => 'Centre de santé adapté, toilettes accessibles.',
                'est_synchronise'                => true, 'synchronise_le' => '2024-11-02 08:30:00',
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 1',
                'date_collecte'          => '2024-11-05 11:00:00',
                'user_id'                  => $agent1?->id,
                'nom_centre'              => 'Maison des Jeunes de Koudougou',
                'region_id' => 14, 'province_id' => 1401, 'commune_id' => 140101, // NANDO / Boulkiemde / Koudougou
                'quartier'             => 'Koudougou Secteur 2',
                'gps_latitude'             => 12.2515, 'gps_longitude' => -2.3627,
                'gps_altitude'             => 270, 'gps_precision' => 4,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Dur',
                'nombre_pieces'               => 5, 'nombre_bureaux_par_piece' => 2,
                'superficie_approximative'         => 200, 'capacite_accueil' => 70,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Oui',
                'conservation_materiel_nuit'  => 'Oui', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Oui',
                'internet_orange_down'     => 15.0, 'internet_orange_up' => 4.0,
                'internet_moov_down'       => 8.0, 'internet_moov_up' => 2.0,
                'groupes_specifiques'          => ['Jeunes'],
                'langues_locales_dominantes' => 'Mooré, Lyélé',
                'observations_particulieres'     => 'Excellente infrastructure, connectivité fibre.',
                'est_synchronise'                => true, 'synchronise_le' => '2024-11-05 12:00:00',
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 3',
                'date_collecte'          => '2024-11-10 08:00:00',
                'user_id'                  => $agent3?->id,
                'nom_centre'              => 'Préfecture de Ouahigouya',
                'region_id' => 17, 'province_id' => 1701, 'commune_id' => 170101, // YAADGA / Yatenga / Ouahigouya
                'quartier'             => 'Ouahigouya Centre',
                'gps_latitude'             => 13.5827, 'gps_longitude' => -2.4181,
                'gps_altitude'             => 330, 'gps_precision' => 3,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Dur',
                'nombre_pieces'               => 7, 'nombre_bureaux_par_piece' => 3,
                'superficie_approximative'         => 350, 'capacite_accueil' => 100,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Oui',
                'conservation_materiel_nuit'  => 'Oui', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Oui',
                'internet_orange_down'     => 10.0, 'internet_orange_up' => 3.0,
                'groupes_specifiques'          => ['Personnes âgées', 'PDI'],
                'langues_locales_dominantes' => 'Mooré, Fulfuldé',
                'observations_particulieres'     => 'Bâtiment préfectoral sécurisé. Zone à risque sécuritaire.',
                'est_synchronise'                => false,
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 2',
                'date_collecte'          => '2024-11-12 13:00:00',
                'user_id'                  => $agent2?->id,
                'nom_centre'              => 'École de Banfora Centre',
                'region_id' => 13, 'province_id' => 1301, 'commune_id' => 130101, // TANNOUNYAN / Comoé / Banfora
                'quartier'             => 'Banfora Secteur 1',
                'gps_latitude'             => 10.6332, 'gps_longitude' => -4.7678,
                'gps_altitude'             => 260, 'gps_precision' => 5,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Semi-dur',
                'nombre_pieces'               => 4, 'nombre_bureaux_par_piece' => 1,
                'superficie_approximative'         => 150, 'capacite_accueil' => 45,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Non',
                'conservation_materiel_nuit'  => 'Non', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Non',
                'internet_telecel_down'    => 4.0, 'internet_telecel_up' => 1.0,
                'groupes_specifiques'          => ['Femmes', 'Jeunes'],
                'langues_locales_dominantes' => 'Dioula, Sénoufo',
                'observations_particulieres'     => 'Bâtiment semi-dur mais bien entretenu.',
                'est_synchronise'                => true, 'synchronise_le' => '2024-11-12 14:00:00',
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 3',
                'date_collecte'          => '2024-11-15 09:30:00',
                'user_id'                  => $agent3?->id,
                'nom_centre'              => "Dispensaire de Fada N'Gourma",
                'region_id' => 3, 'province_id' => 301, 'commune_id' => 30101, // GOULMOU / Gourma / Fada N'Gourma
                'quartier'             => 'Fada Centre',
                'gps_latitude'             => 12.0596, 'gps_longitude' => 0.3499,
                'gps_altitude'             => 290, 'gps_precision' => 8,
                'voies_acces_praticables' => 'Non', 'type_batiment' => 'Banco',
                'nombre_pieces'               => 2, 'nombre_bureaux_par_piece' => 1,
                'superficie_approximative'         => 60, 'capacite_accueil' => 15,
                'ouvertures_securisees'          => 'Non', 'presence_vigile' => 'Non',
                'conservation_materiel_nuit'  => 'Non', 'espace_exterieur_disponible' => 'Non',
                'toilettes_disponibles'        => 'Non', 'electricite_sonabel' => 'Non',
                'reseau_resina_interconnecte'    => 'Non',
                'groupes_specifiques'          => ['PDI'],
                'langues_locales_dominantes' => 'Gourmantchéma',
                'observations_particulieres'     => "Zone en situation d'urgence humanitaire. Infrastructure très basique.",
                'est_synchronise'                => false,
            ],
            [
                'nom_collecteur'           => 'Agent de Collecte 1',
                'date_collecte'          => '2024-11-18 16:00:00',
                'user_id'                  => $agent1?->id,
                'nom_centre'              => 'Centre Culturel de Ziniaré',
                'region_id' => 4, 'province_id' => 401, 'commune_id' => 40101, // OUBRI / Bassitenga / Ziniaré
                'quartier'             => 'Ziniaré Secteur 4',
                'gps_latitude'             => 12.5820, 'gps_longitude' => -1.2974,
                'gps_altitude'             => 310, 'gps_precision' => 4,
                'voies_acces_praticables' => 'Oui', 'type_batiment' => 'Dur',
                'nombre_pieces'               => 5, 'nombre_bureaux_par_piece' => 2,
                'superficie_approximative'         => 220, 'capacite_accueil' => 65,
                'ouvertures_securisees'          => 'Oui', 'presence_vigile' => 'Oui',
                'conservation_materiel_nuit'  => 'Oui', 'espace_exterieur_disponible' => 'Oui',
                'toilettes_disponibles'        => 'Oui', 'electricite_sonabel' => 'Oui',
                'reseau_resina_interconnecte'    => 'Non',
                'internet_orange_down'     => 7.0, 'internet_orange_up' => 2.0,
                'internet_moov_down'       => 5.5, 'internet_moov_up' => 1.2,
                'groupes_specifiques'          => ['Jeunes', 'Femmes'],
                'langues_locales_dominantes' => 'Mooré',
                'observations_particulieres'     => 'Centre culturel bien équipé, proche de la route nationale.',
                'est_synchronise'                => true, 'synchronise_le' => '2024-11-18 17:00:00',
            ],
        ];

        foreach ($centres as $data) {
            Centre::create($data);
        }

        $this->command->info('✅ 10 centres créés.');
    }
}
