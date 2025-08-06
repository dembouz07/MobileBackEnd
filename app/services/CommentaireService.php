<?php

namespace App\services;

use App\Models\Commentaire;

class CommentaireService
{
    /**
     * Récupérer tous les commentaires avec leurs auteurs et projets liés.
     */
    public function index()
    {
        return Commentaire::with(['auteur', 'projet'])->get();
    }

    /**
     * Créer un nouveau commentaire.
     */
    public function store(array $data)
    {
        return Commentaire::create($data);
    }

    /**
     * Afficher un commentaire spécifique.
     */
    public function show($id)
    {
        return Commentaire::with(['auteur', 'projet'])->findOrFail($id);
    }

    /**
     * Mettre à jour un commentaire.
     */
    public function update(array $data, $id)
    {
        $commentaire = Commentaire::findOrFail($id);
        $commentaire->update($data);
        return $commentaire;
    }

    /**
     * Supprimer un commentaire.
     */
    public function destroy($id)
    {
        $commentaire = Commentaire::findOrFail($id);
        return $commentaire->delete();
    }
}
