<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommandeRequest;
use App\Models\Commande;
use App\services\CommandeService;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    protected $commandeService;

    public function __construct()
    {
        $this->commandeService = new CommandeService();
    }

    /**
     * Lister toutes les commandes
     */
    public function index()
    {
        $commandes = $this->commandeService->index();
        return response()->json($commandes);
    }

    /**
     * Créer une nouvelle commande
     */
    public function store(CommandeRequest $request)
    {
        $commande = $this->commandeService->store($request->validated());
        return response()->json($commande, 201);
    }

    /**
     * Afficher une commande
     */
    public function show($id)
    {
        $commande = $this->commandeService->show($id);
        return response()->json($commande);
    }

    /**
     * Mettre à jour une commande
     */
    public function update(CommandeRequest $request, int $id)
    {
        $updated = $this->commandeService->update($request->validated(), $id);
        return response()->json($updated);
    }

    /**
     * Supprimer une commande
     */
    public function destroy(Commande $commande)
    {
        $this->commandeService->destroy($commande);
        return response()->json(['message' => 'Commande supprimée.'], 204);
    }
}
