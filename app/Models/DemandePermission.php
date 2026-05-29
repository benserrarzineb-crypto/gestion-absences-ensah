<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandePermission extends Model
{
    protected $table = 'demandes_permission';

    protected $fillable = [
        'etudiant_id', 'enseignant_id', 'element_id',
        'message', 'etat', 'reponse',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }
}