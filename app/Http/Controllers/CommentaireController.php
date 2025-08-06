<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentaireRequest;
use App\services\CommentaireService;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    protected $commentaireService;

    public function __construct()
    {
        $this->commentaireService = new CommentaireService();
    }

    /**
     * GET /api/commentaires
     */
    public function index()
    {
        return response()->json($this->commentaireService->index());
    }

    /**
     * POST /api/commentaires
     */
    public function store(CommentaireRequest $request)
    {
        $commentaire = $this->commentaireService->store($request->validated());
        return response()->json($commentaire, 201);
    }

    /**
     * GET /api/commentaires/{id}
     */
    public function show($id)
    {
        return response()->json($this->commentaireService->show($id));
    }

    /**
     * PUT /api/commentaires/{id}
     */
    public function update(CommentaireRequest $request, $id)
    {
        $commentaire = $this->commentaireService->update($request->validated(), $id);
        return response()->json($commentaire);
    }

    /**
     * DELETE /api/commentaires/{id}
     */
    public function destroy($id)
    {
        $this->commentaireService->destroy($id);
        return response()->json(['message' => 'Commentaire supprimé avec succès.']);
    }
}
