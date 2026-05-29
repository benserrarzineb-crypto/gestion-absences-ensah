<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    protected $fillable = [
        'alias', 'intitule', 'annee_accreditation',
        'annee_fin_accreditation', 'coordonnateur_id'
    ];

    public function niveaux()
    {
        return $this->hasMany(Niveau::class);
    }

    public function coordonnateur()
    {
        return $this->belongsTo(Enseignant::class, 'coordonnateur_id');
    }
}