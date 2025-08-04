<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


class CreateTechniciensTable extends Migration{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Création de la table 'techniciens'
        if (!Schema::hasTable('techniciens')) {
            Schema::create('techniciens', function (Blueprint $table) {
                $table->id();
                $table->string('nom');
                $table->string('email')->unique();
                $table->string('telephone')->nullable();
                $table->timestamps();
                $table->string('spécialité')->default('Général');
            });

            // Insertion de données par défaut après la création de la table
        
                DB::table('techniciens')->insert([
                    ['nom' => 'Technicien 1', 'email' => 'tech1@gmail.com', 'spécialité' => 'Informatique'],
                    ['nom' => 'Technicien 2', 'email' => 'tech2@gmail.com', 'spécialité' => 'Réseau'],
                ]);
        }
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Suppression de la table 'techniciens' si elle existe
        Schema::dropIfExists('techniciens');
    }
}    

