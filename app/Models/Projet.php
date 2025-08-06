<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function taches()
    {
        return $this->hasMany(Tache::class);
    }

    public function documents()
    {
        return $this->hasMany(ProjetDocument::class);
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
}
