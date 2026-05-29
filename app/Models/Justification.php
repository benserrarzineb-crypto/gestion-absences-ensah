<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Justification extends Model
{
    protected $fillable = [
        'absence_id', 'fichier', 'etat', 'commentaire_admin',
    ];

    public function absence()
    {
        return $this->belongsTo(Absence::class);
    }
}