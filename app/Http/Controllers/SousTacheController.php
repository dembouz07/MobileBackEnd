<?php

namespace App\Http\Controllers;

use App\Http\Requests\SousTacheRequest;
use App\services\SousTacheService;
use Illuminate\Http\Request;

class SousTacheController extends Controller
{
    protected $sousTacheService;

    public function __construct()
    {
        $this->sousTacheService = new SousTacheService();
    }

    /**
     * GET /api/sous-taches
     */
    public function index()
    {
        return response()->json($this->sousTacheService->index());
    }

    /**
     * POST /api/sous-taches
     */
    public function store(SousTacheRequest $request)
    {
        $sousTache = $this->sousTacheService->store($request->validated());
        return response()->json($sousTache, 201);
    }

    /**
     * GET /api/sous-taches/{id}
     */
    public function show($id)
    {
        return response()->json($this->sousTacheService->show($id));
    }

    /**
     * PUT /api/sous-taches/{id}
     */
    public function update(SousTacheRequest $request, $id)
    {
        $sousTache = $this->sousTacheService->update($request->validated(), $id);
        return response()->json($sousTache);
    }

    /**
     * DELETE /api/sous-taches/{id}
     */
    public function destroy($id)
    {
        $this->sousTacheService->destroy($id);
        return response()->json(['message' => 'Sous-tâche supprimée avec succès.']);
    }
}
