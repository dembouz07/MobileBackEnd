<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjetDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => 'nullable|string|max:255',
            'fichier' => 'required|string',
            'type' => 'nullable|in:pdf,excel,png',
            'taille' => 'nullable|integer|min:0',
            'url' => 'nullable|url',
            'projet_id' => 'required|exists:projets,id',
        ];
    }
}
