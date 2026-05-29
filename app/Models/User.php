<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'enabled', 'locked', 'failed_attempts',
        'etudiant_id', 'enseignant_id', 'photo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function connexionLogs()
    {
        return $this->hasMany(ConnexionLog::class);
    }

    public function actionLogs()
    {
        return $this->hasMany(ActionLog::class);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isEnseignant(): bool { return $this->role === 'enseignant'; }
    public function isEtudiant(): bool { return $this->role === 'etudiant'; }
}