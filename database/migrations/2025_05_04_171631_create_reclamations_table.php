<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReclamationsTable extends Migration
{
    public function up()
    {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id();
            $table->string('nom_client');
            $table->string('adress');
            $table->string('telephone');
            $table->string('adress_email');
            $table->date('datedeb');
            $table->date('datefin');
            $table->string('etat')->nullable();
            $table->string('type');
            $table->text('commentaire')->nullable();
            $table->text('description')->nullable();

            $table->unsignedBigInteger('technicien_id')->nullable();
            $table->foreign('technicien_id')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reclamations');
    }
}
