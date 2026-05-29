<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConnexionLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'ip_address', 'connected_at'];

    protected $casts = ['connected_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}