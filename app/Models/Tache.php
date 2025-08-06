<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }

    public function sousTaches()
    {
        return $this->hasMany(SousTache::class);
    }
}
