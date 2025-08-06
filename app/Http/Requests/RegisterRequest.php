<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'nom_complet' => 'required|string',
            'email' => 'required|email',
            'telephone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,client,fournisseur,chef_projet',
            'status' => 'required|in:active,blocked',
            'password' => 'required|string|min:6',
        ];
    }
}
