<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    //

    protected $fillable = [
        'nom',
        'prenom',
        'numero_telephone',
        'adresse',
        "email",
        'photo_profil',
        'bio'
    ];
}

