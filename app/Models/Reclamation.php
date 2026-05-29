<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    protected $fillable = [
        'etudiant_id', 'absence_id', 'message', 'reponse', 'etat',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function absence()
    {
        return $this->belongsTo(Absence::class);
    }
}