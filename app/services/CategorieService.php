<?php

namespace App\services;

use App\Models\Categorie;

class CategorieService
{
    /**
     * Récupère toutes les catégories.
     */
    public function index()
    {
        return Categorie::all();
    }

    /**
     * Crée une nouvelle catégorie.
     */
    public function store(array $data)
    {
        return Categorie::create($data);
    }

    /**
     * Affiche une catégorie spécifique.
     */
    public function show($id)
    {
        return Categorie::findOrFail($id);
    }

    /**
     * Met à jour une catégorie.
     */
    public function update(array $data, $id)
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->update($data);
        return $categorie;
    }

    /**
     * Supprime une catégorie.
     */
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);
        return $categorie->delete();
    }
}
