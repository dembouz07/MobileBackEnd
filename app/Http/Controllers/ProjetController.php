<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjetRequest;
use App\services\ProjetService;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    protected $projetService;

    public function __construct()
    {
        $this->projetService = new ProjetService();
    }

    /**
     * GET /api/projets
     */
    public function index()
    {
        return response()->json($this->projetService->index());
    }

    /**
     * POST /api/projets
     */
    public function store(ProjetRequest $request)
    {
        $projet = $this->projetService->store($request->validated());
        return response()->json($projet, 201);
    }

    /**
     * GET /api/projets/{id}
     */
    public function show($id)
    {
        return response()->json($this->projetService->show($id));
    }

    /**
     * PUT /api/projets/{id}
     */
    public function update(ProjetRequest $request, $id)
    {
        $projet = $this->projetService->update($request->validated(), $id);
        return response()->json($projet);
    }

    /**
     * DELETE /api/projets/{id}
     */
    public function destroy($id)
    {
        $this->projetService->destroy($id);
        return response()->json(['message' => 'Projet supprimé avec succès.']);
    }
}
