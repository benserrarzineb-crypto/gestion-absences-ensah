<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'page_visited', 'method', 'visited_at'];

    protected $casts = ['visited_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}