<?php

namespace App\Http\Controllers;

use App\Http\Requests\TacheRequest;
use App\services\TacheService;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    protected $tacheService;

    public function __construct()
    {
        $this->tacheService = new TacheService();
    }

    /**
     * GET /api/taches
     */
    public function index()
    {
        return response()->json($this->tacheService->index());
    }

    /**
     * POST /api/taches
     */
    public function store(TacheRequest $request)
    {
        $tache = $this->tacheService->store($request->validated());
        return response()->json($tache, 201);
    }

    /**
     * GET /api/taches/{id}
     */
    public function show($id)
    {
        return response()->json($this->tacheService->show($id));
    }

    /**
     * PUT /api/taches/{id}
     */
    public function update(TacheRequest $request, $id)
    {
        $tache = $this->tacheService->update($request->validated(), $id);
        return response()->json($tache);
    }

    /**
     * DELETE /api/taches/{id}
     */
    public function destroy($id)
    {
        $this->tacheService->destroy($id);
        return response()->json(['message' => 'Tâche supprimée avec succès.']);
    }
}
