<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    protected $fillable = [
        'etudiant_id', 'enseignant_id', 'element_id',
        'date_absence', 'type_seance', 'etat', 'annee_academique'
    ];

    protected $casts = ['date_absence' => 'datetime'];

    public static function anneeEnCours(): string
    {
        $annee = now()->year;
        $mois = now()->month;
        return $mois >= 9 ? "{$annee}-" . ($annee + 1) : ($annee - 1) . "-{$annee}";
    }

    public function etudiant() { return $this->belongsTo(Etudiant::class); }
    public function enseignant() { return $this->belongsTo(Enseignant::class); }
    public function element() { return $this->belongsTo(Element::class); }
    public function justification() { return $this->hasOne(Justification::class); }
    public function reclamations() { return $this->hasMany(Reclamation::class); }
}