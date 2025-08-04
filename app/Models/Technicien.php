<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technicien extends Model
{
    use HasFactory;

    // Indique à Eloquent quel est le nom de la table associée
    protected $table = 'techniciens';

    // Si tu souhaites autoriser des attributs mass-assignable
    protected $fillable = ['nom', 'email', 'telephone', 'role'];


    public function missions() {
        return $this->hasMany(Mission::class);
    }
}



