<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;
    protected $fillable = ['client','lieu','dateDeb','dateFin','etat', 'technicien_id', 'commentaires', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
