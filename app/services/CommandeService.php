<?php

namespace App\services;

use App\Models\Commande;
use App\Models\CommandeProduit;
use App\Models\Produit;
use Illuminate\Support\Facades\DB;

class CommandeService
{
    /**
     * Lister toutes les commandes avec leurs produits.
     */
    public function index()
    {
        return Commande::with(['fournisseur', 'projet', 'produits'])->get();
    }

    /**
     * Créer une commande avec ses produits.
     */
    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            $total = 0;

            // Création de la commande
            $commande = Commande::create([
                'fournisseur_id' => $data['fournisseur_id'],
                'projet_id'      => $data['projet_id'] ?? null,
                'etat'           => $data['etat'] ?? 'en_attente',
                'montant_total'  => 0, // sera mis à jour après calcul
            ]);

            // Ajout des produits à la commande
            foreach ($data['produits'] as $produitData) {
                $produit = Produit::findOrFail($produitData['produit_id']);
                $quantite = $produitData['quantite'];
                $prixUnitaire = $produit->prix;

                CommandeProduit::create([
                    'commande_id'   => $commande->id,
                    'produit_id'    => $produit->id,
                    'quantite'      => $quantite,
                    'prix_unitaire' => $prixUnitaire,
                ]);

                $total += $quantite * $prixUnitaire;
            }

            // Mise à jour du montant total de la commande
            $commande->update(['montant_total' => $total]);

            return $commande->load(['produits', 'fournisseur', 'projet']);
        });
    }
    /**
     * Afficher une commande avec ses détails.
     */
    public function show($id)
    {
        return Commande::with(['fournisseur', 'projet', 'produits'])->findOrFail($id);
    }

    /**
     * Mettre à jour une commande (sans changer les produits).
     */
    public function update(array $data, $id)
    {
        $commande = Commande::findOrFail($id);
        $commande->update($data);
        return $commande->load(['produits', 'fournisseur', 'projet']);
    }

    /**
     * Supprimer une commande ainsi que ses produits liés.
     */
    public function destroy($id)
    {
        $commande = Commande::findOrFail($id);
        $commande->delete();
        return true;
    }
}
