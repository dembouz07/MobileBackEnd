<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\ProjetDocumentController;
use App\Http\Controllers\SousTacheController;
use App\Http\Controllers\TacheController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/user', [AuthController::class, 'getAuthenticatedUser'])->middleware('auth:api');
    Route::post('/logout',  [AuthController::class, 'logout'])->middleware('auth:api');

        // Users
        Route::get('/users', [AuthController::class, 'index'])->middleware('auth:api');
        Route::get('/users/{id}', [AuthController::class, 'show'])->middleware('auth:api');
        Route::put('/users/{id}', [AuthController::class, 'update'])->middleware('auth:api');
        Route::delete('/users/{id}', [AuthController::class, 'destroy'])->middleware('auth:api');

        // 📁 Catégories
        Route::apiResource('categories', CategorieController::class)->middleware('auth:api');

        // 📦 Produits
        Route::apiResource('produits', ProduitController::class)->middleware('auth:api');

        // 📃 Commentaires
        Route::apiResource('commentaires', CommentaireController::class)->middleware('auth:api');

        // 🛒 Commandes
        Route::apiResource('commandes', CommandeController::class)->middleware('auth:api');

        // 🏗️ Projets
        Route::apiResource('projets', ProjetController::class)->middleware('auth:api');

        // 📂 Documents de projet
        Route::apiResource('projet-documents', ProjetDocumentController::class)->middleware('auth:api');

        // ✅ Tâches
        Route::apiResource('taches', TacheController::class)->middleware('auth:api');

        // 🔹 Sous-tâches
        Route::apiResource('sous-taches', SousTacheController::class)->middleware('auth:api');
});
