<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Bureau;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'lieu_naissance', 
        'domaine',
        'filiere',
        'specialite',
         'annee',
        'email',
        'password',
        'role',
        'bureau_id' // ✅ مهم
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ✅ relation مع bureau
    public function bureau()
    {
        return $this->belongsTo(Bureau::class);
    }
}