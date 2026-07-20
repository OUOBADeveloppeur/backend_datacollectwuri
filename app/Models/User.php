<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'full_name',
        'password',
        'role',
        'region_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'region_id' => 'integer',
    ];

    /**
     * Les centres collectés par cet utilisateur.
     */
    public function centres()
    {
        return $this->hasMany(Centre::class);
    }

    /**
     * Vérifie si l'utilisateur est administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'ADMIN';
    }

    /**
     * Vérifie si l'utilisateur est un agent de collecte.
     */
    public function isAgent(): bool
    {
        return $this->role === 'AGENT';
    }
}
