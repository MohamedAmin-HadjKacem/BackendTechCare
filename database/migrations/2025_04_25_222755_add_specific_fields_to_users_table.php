<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSpecificFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('disponibilite')->nullable(); // Pour Technicien
            $table->string('specialite')->nullable(); // Pour Technicien
            $table->string('type')->nullable(); // Pour Client
            $table->string('telephone')->nullable(); // Commun à Client et Technicien
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['disponibilite', 'specialite', 'type', 'telephone']);
        });
    }
}
