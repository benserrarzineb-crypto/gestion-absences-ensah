<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Element extends Model
{
    protected $fillable = ['titre', 'code', 'module_id'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }
}