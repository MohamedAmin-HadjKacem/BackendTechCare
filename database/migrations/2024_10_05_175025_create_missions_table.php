<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->string('nom_installation');
            $table->string('nom_client');
            $table->string('adresse_client');
            $table->string('numero_client');
            $table->date('date_ouverture'); 
            $table->enum('statut', ['assignée', 'non assignée'])->default('non assignée'); 
            $table->foreignId('technicien_id')->nullable()->constrained('techniciens'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('missions');
    }
}
