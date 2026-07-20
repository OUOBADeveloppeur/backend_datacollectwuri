<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centres', function (Blueprint $table) {
            $table->id();

            // Collecteur
            $table->string('nom_collecteur');
            $table->dateTime('date_collecte');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Identité du centre
            $table->string('nom_centre');
            $table->unsignedInteger('region_id');
            $table->unsignedInteger('province_id');
            $table->unsignedInteger('commune_id');
            $table->string('quartier');

            // GPS
            $table->decimal('gps_latitude', 10, 7);
            $table->decimal('gps_longitude', 10, 7);
            $table->decimal('gps_altitude', 8, 2)->default(0);
            $table->decimal('gps_precision', 6, 2)->default(0);

            // Bâtiment
            $table->string('voies_acces_praticables', 3); // Oui/Non
            $table->string('type_batiment', 20);           // Dur/Semi-dur/Banco
            $table->unsignedSmallInteger('nombre_pieces')->default(0);
            $table->unsignedSmallInteger('nombre_bureaux_par_piece')->default(0);
            $table->decimal('superficie_approximative', 8, 2)->default(0);
            $table->unsignedSmallInteger('capacite_accueil')->default(0);

            // Sécurité & équipements
            $table->string('ouvertures_securisees', 3);
            $table->string('presence_vigile', 3);
            $table->string('conservation_materiel_nuit', 3);
            $table->string('espace_exterieur_disponible', 3);
            $table->string('toilettes_disponibles', 3);
            $table->string('electricite_sonabel', 3);
            $table->string('reseau_resina_interconnecte', 3);

            // Internet (Mbps, optionnel)
            $table->decimal('internet_moov_down', 6, 2)->nullable();
            $table->decimal('internet_moov_up', 6, 2)->nullable();
            $table->decimal('internet_orange_down', 6, 2)->nullable();
            $table->decimal('internet_orange_up', 6, 2)->nullable();
            $table->decimal('internet_telecel_down', 6, 2)->nullable();
            $table->decimal('internet_telecel_up', 6, 2)->nullable();

            // Données sociales
            $table->json('groupes_specifiques')->nullable();
            $table->string('langues_locales_dominantes');
            $table->text('observations_particulieres')->nullable();

            // Photos
            $table->string('chemin_photo_centre')->nullable();
            $table->string('chemin_photo_centre2')->nullable();

            // Synchronisation
            $table->boolean('est_synchronise')->default(false);
            $table->dateTime('synchronise_le')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centres');
    }
};
