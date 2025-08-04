<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReclamationController;

// Routes sécurisées par middleware (auth:sanctum)
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Auth
Route::post('/login', [AuthController::class, 'login']);

// Techniciens
Route::post('/techniciens/store', [TechnicienController::class, 'store']);
Route::put('/techniciens/edit/{id}', [TechnicienController::class, 'update']);
Route::delete('/techniciens/delete/{id}', [TechnicienController::class, 'destroy']);
Route::get('/techniciens', [TechnicienController::class, 'index']);
Route::get('/techniciens/{id}', [TechnicienController::class, 'show']);


// Clients
Route::post('/clients/store', [ClientController::class, 'store']);
Route::post('/clients/edit', [ClientController::class, 'update']);
Route::delete('/clients/delete/{id}', [ClientController::class, 'destroy']);
Route::get('/clients', [ClientController::class, 'index']);
Route::get('/clients/{id}', [ClientController::class, 'show']);

Route::post('clients/{clientId}/assign-mission', [ClientController::class, 'assignMission']);

// Missions
Route::get('/missions', [MissionController::class, 'index']);
Route::post('/missions/add', [MissionController::class, 'store']);
Route::post('/missions/addTech', [MissionController::class, 'addTech']);
Route::get('/reclamations/stats/en-attente', [ReclamationController::class, 'countEnAttente']);
Route::get('/reclamations/stats/par-type', [ReclamationController::class, 'repartitionParType']);
Route::get('/reclamations/stats/par-etat', [ReclamationController::class, 'repartitionParEtat']);
Route::get('/reclamations/stats/semaine', [ReclamationController::class, 'evolutionParSemaine']);
Route::get('/reclamations/stats/mois', [ReclamationController::class, 'reclamationsParMois']);
Route::get('/reclamations/stats/techniciens', [ReclamationController::class, 'reclamationsParTechnicien']);
// Admin
Route::post('/admin/create-mission', [AdminController::class, 'createMission']);
Route::delete('/admin/delete-mission/{id}', [AdminController::class, 'deleteMission']);


Route::prefix('reclamations')->group(function () {
    Route::put('/{id}', [ReclamationController::class, 'terminerReclamation']); // Met à jour une réclamation

    Route::get('/', [ReclamationController::class, 'index']); // Liste des réclamations des techniciens
    Route::post('/', [ReclamationController::class, 'store']); // Création d'une réclamation
    Route::get('/create', [ReclamationController::class, 'create']); // Récupère les techniciens (utilisateurs avec rôle technicien)
    Route::get('/{id}/edit', [ReclamationController::class, 'edit']); // Récupère une réclamation à modifier
    Route::delete('/{id}', [ReclamationController::class, 'destroy']); // Supprime une réclamation
    Route::post('/add-tech', [ReclamationController::class, 'addTech']); // Affecte un technicien à une réclamation
    Route::get('/telephone/{telephone}', [ReclamationController::class, 'getByTelephone']);



});
