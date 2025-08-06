<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = ['fournisseur_id', 'projet_id', 'montant_total', 'etat'];

    public function fournisseur()
    {
        return $this->belongsTo(User::class, 'fournisseur_id');
    }

    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produits')
            ->withPivot('quantite', 'prix_unitaire')
            ->withTimestamps();
    }
}
