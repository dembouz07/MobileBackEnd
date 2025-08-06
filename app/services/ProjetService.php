<?php

namespace App\services;

use App\Models\Projet;
use Illuminate\Support\Facades\DB;

class ProjetService
{
    public function index()
    {
        return Projet::with(['client', 'taches', 'commentaires', 'commandes'])->get();
    }

    public function store(array $data)
    {
        return Projet::create($data);
    }

    public function show($id)
    {
        return Projet::with(['client', 'taches', 'documents', 'commentaires', 'commandes'])->findOrFail($id);
    }

    public function update(array $data, $id)
    {
        $projet = Projet::findOrFail($id);
        $projet->update($data);
        return $projet;
    }

    public function destroy($id)
    {
        $projet = Projet::findOrFail($id);
        return $projet->delete();
    }
}
