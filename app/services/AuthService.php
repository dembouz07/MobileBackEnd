<?php

namespace App\services;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function getAll()
    {
        return User::all();
    }
    /**
     * Enregistre un nouvel utilisateur et retourne un token JWT.
     */
    public function register(array $data)
    {
        $user = User::create([
            'nom_complet' => $data['nom_complet'],
            'email'       => $data['email'],
            'telephone'   => $data['telephone'] ?? null,
            'role'        => $data['role'],
            'status'      => $data['status'],
            'password'    => bcrypt($data['password']),
        ]);

        $token = JWTAuth::fromUser($user);

        return $this->respondWithToken($token, $user);
    }

    /**
     * Connecte un utilisateur et retourne un token JWT.
     */
    public function login(array $credentials)
    {
        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json(['error' => 'Identifiants invalides'], 401);
        }

        return $this->respondWithToken($token, auth('api')->user());
    }

    /**
     * Déconnecte l’utilisateur.
     */
    public function logout()
    {
        auth('api')->logout();
        return response()->json(['message' => 'Déconnecté avec succès']);
    }

    /**
     * Récupère les informations de l’utilisateur connecté.
     */
    public function me()
    {
        return response()->json(auth('api')->user());
    }

    /**
     * Formate la réponse avec le token JWT.
     */
    protected function respondWithToken($token, $user)
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
            'user'         => $user
        ]);
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(array $data, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'nom_complet' => $data['nom_complet'] ?? $user->nom_complet,
            'email'       => $data['email'] ?? $user->email,
            'telephone'   => $data['telephone'] ?? $user->telephone,
            'role'        => $data['role'] ?? $user->role,
            'status'      => $data['status'] ?? $user->status,
            'password'    => isset($data['password']) ? bcrypt($data['password']) : $user->password,
        ]);

        return $user;
    }

    /**
     * Voir un utilisateur spécifique
     */
    public function show($id)
    {
        return User::findOrFail($id);
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }

}
