<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    protected $fillable = [
        'nom_fr', 'prenom_fr', 'nom_ar', 'prenom_ar',
        'cin', 'email', 'telephone',
    ];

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