<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'disponibilite',
        'specialite',
        'type',
        'telephone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relations missions
    public function missions()
    {
        return $this->hasMany(Mission::class, 'client_id');
    }

    public function assignedMissions()
    {
        return $this->hasMany(Mission::class, 'technicien_id');
    }

    // Vérification des rôles
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isClient()
    {
        return $this->role === 'client';
    }

    public function isTechnicien()
    {
        return $this->role === 'technicien';
    }
    public function reclamations()
{
    return $this->hasMany(Reclamation::class, 'technicien_id');
}

}
