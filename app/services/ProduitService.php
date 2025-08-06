<?php

namespace App\services;

use App\Models\Produit;

class ProduitService
{
    /**
     * Retourne tous les produits avec leurs catégories et fournisseurs.
     */
    public function index()
    {
        return Produit::with(['categorie', 'fournisseur'])->get();
    }

    /**
     * Crée un nouveau produit.
     */
    public function store(array $data)
    {
        return Produit::create($data);
    }

    /**
     * Affiche un produit spécifique.
     */
    public function show($id)
    {
        return Produit::with(['categorie', 'fournisseur'])->findOrFail($id);
    }

    /**
     * Met à jour un produit.
     */
    public function update(array $data, $id)
    {
        $produit = Produit::findOrFail($id);
        $produit->update($data);
        return $produit;
    }

    /**
     * Supprime un produit.
     */
    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);
        return $produit->delete();
    }
}
