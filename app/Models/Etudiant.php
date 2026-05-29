<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Etudiant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nom_fr', 'prenom_fr', 'nom_ar', 'prenom_ar',
        'massar', 'cin', 'email', 'telephone',
        'date_naissance', 'niveau_id', 'photo',
    ];

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenom_fr . ' ' . $this->nom_fr;
    }
}