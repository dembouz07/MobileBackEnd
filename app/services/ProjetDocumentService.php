<?php

namespace App\services;

use App\Models\ProjetDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjetDocumentService
{
    public function index()
    {
        return ProjetDocument::all();
    }

    public function store(array $data)
    {
        if (isset($data['fichier']) && $data['fichier']->isValid()) {
            $file = $data['fichier'];
            $path = $file->store('documents');

            $data['fichier'] = $path;
            $data['taille'] = $file->getSize();
            $data['type'] = $file->getClientOriginalExtension();
            $data['url'] = Storage::url($path);
        }

        return ProjetDocument::create($data);
    }

    public function show($id)
    {
        return ProjetDocument::findOrFail($id);
    }

    public function update(array $data, $id)
    {
        $doc = ProjetDocument::findOrFail($id);

        if (isset($data['fichier']) && $data['fichier']->isValid()) {
            // Supprimer l’ancien fichier si présent
            if ($doc->fichier) {
                Storage::delete($doc->fichier);
            }

            $file = $data['fichier'];
            $path = $file->store('documents');

            $data['fichier'] = $path;
            $data['taille'] = $file->getSize();
            $data['type'] = $file->getClientOriginalExtension();
            $data['url'] = Storage::url($path);
        }

        $doc->update($data);
        return $doc;
    }

    public function destroy($id)
    {
        $doc = ProjetDocument::findOrFail($id);

        // Supprimer le fichier du disque
        if ($doc->fichier) {
            Storage::delete($doc->fichier);
        }

        $doc->delete();
        return response()->json(['message' => 'Document supprimé avec succès']);
    }
}
