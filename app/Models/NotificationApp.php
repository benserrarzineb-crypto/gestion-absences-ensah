<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationApp extends Model
{
    protected $table = 'notifications_app';

    protected $fillable = ['user_id', 'message', 'lu'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}