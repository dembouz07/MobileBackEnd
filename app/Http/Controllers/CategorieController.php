<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategorieRequest;
use App\services\CategorieService;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    protected $categorieService;

    public function __construct()
    {
        $this->categorieService = new CategorieService();
    }

    /**
     * GET /api/categories
     */
    public function index()
    {
        return response()->json($this->categorieService->index());
    }

    /**
     * POST /api/categories
     */
    public function store(CategorieRequest $request)
    {
        $categorie = $this->categorieService->store($request->validated());
        return response()->json($categorie, 201);
    }

    /**
     * GET /api/categories/{id}
     */
    public function show($id)
    {
        return response()->json($this->categorieService->show($id));
    }

    /**
     * PUT /api/categories/{id}
     */
    public function update(CategorieRequest $request, $id)
    {
        $categorie = $this->categorieService->update($request->validated(), $id);
        return response()->json($categorie);
    }

    /**
     * DELETE /api/categories/{id}
     */
    public function destroy($id)
    {
        $this->categorieService->destroy($id);
        return response()->json(['message' => 'Catégorie supprimée avec succès.']);
    }
}
