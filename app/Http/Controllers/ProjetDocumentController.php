<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjetDocumentRequest;
use App\services\ProjetDocumentService;
use Illuminate\Http\Request;

class ProjetDocumentController extends Controller
{
    protected $projetDocumentService;

    public function __construct()
    {
        $this->projetDocumentService = new ProjetDocumentService();
    }

    /**
     * GET /api/v1/projet-documents
     */
    public function index()
    {
        return $this->projetDocumentService->index();
    }

    /**
     * POST /api/v1/projet-documents
     */
    public function store(ProjetDocumentRequest $request)
    {
        return $this->projetDocumentService->store($request->validated());
    }

    /**
     * GET /api/v1/projet-documents/{id}
     */
    public function show($id)
    {
        return $this->projetDocumentService->show($id);
    }

    /**
     * PUT /api/v1/projet-documents/{id}
     */
    public function update(ProjetDocumentRequest $request, $id)
    {
        return $this->projetDocumentService->update($request->validated(), $id);
    }

    /**
     * DELETE /api/v1/projet-documents/{id}
     */
    public function destroy($id)
    {
        return $this->projetDocumentService->destroy($id);
    }
}
