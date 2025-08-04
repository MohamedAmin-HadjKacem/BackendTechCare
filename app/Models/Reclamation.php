<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_client',
        'adress',
        'telephone',
        'adress_email',
        'datedeb',
        'datefin',
        'etat',
        'type',
        'commentaire',
        'description',
        'technicien_id',
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}


    public function technicien()
    {
        return $this->belongsTo(User::class, 'technicien_id')->where('role', 'technicien');
    }
}
