<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProduitRequest;
use App\services\ProduitService;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    protected $produitService;

    public function __construct()
    {
        $this->produitService = new ProduitService();
    }

    /**
     * GET /api/produits
     */
    public function index()
    {
        return response()->json($this->produitService->index());
    }

    /**
     * POST /api/produits
     */
    public function store(ProduitRequest $request)
    {
        $produit = $this->produitService->store($request->validated());
        return response()->json($produit, 201);
    }

    /**
     * GET /api/produits/{id}
     */
    public function show($id)
    {
        return response()->json($this->produitService->show($id));
    }

    /**
     * PUT /api/produits/{id}
     */
    public function update(ProduitRequest $request, $id)
    {
        $produit = $this->produitService->update($request->validated(), $id);
        return response()->json($produit);
    }

    /**
     * DELETE /api/produits/{id}
     */
    public function destroy($id)
    {
        $this->produitService->destroy($id);
        return response()->json(['message' => 'Produit supprimé avec succès.']);
    }
}
