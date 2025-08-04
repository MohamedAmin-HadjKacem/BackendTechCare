<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMissionsTableForUserRelation extends Migration
{
    public function up()
    {
        Schema::table('missions', function (Blueprint $table) {
            // Supprimer la clé étrangère AVANT de supprimer la colonne
            $table->dropForeign(['technicien_id']);

            // Maintenant tu peux supprimer la colonne
            $table->dropColumn('technicien_id');

            // Ajouter la nouvelle colonne user_id
            $table->unsignedBigInteger('user_id')->nullable();

            // Et sa clé étrangère
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

    }

    public function down()
    {
        Schema::table('missions', function (Blueprint $table) {
            // Revenir en arrière
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            // Recréer la colonne supprimée
            $table->unsignedBigInteger('technicien_id')->nullable();
        });
    }
}
