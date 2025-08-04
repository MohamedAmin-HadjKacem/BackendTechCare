<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // Créer une mission
    public function createMission(Request $request)
    {
        // Valider les données
        $validated = $request->validate([
            'dateOuverture' => 'required|date',
            'details' => 'required|string',
            'nomInstallation' => 'required|string',
            'status' => 'required|string',
        ]);

        // Créer la mission
        $mission = new \App\Models\Mission();
        $mission->dateOuverture = $validated['dateOuverture'];
        $mission->details = $validated['details'];
        $mission->nomInstallation = $validated['nomInstallation'];
        $mission->status = $validated['status'];
        $mission->save();

        return response()->json(['message' => 'Mission créée avec succès', 'mission' => $mission]);
    }

    // Supprimer une mission
    public function deleteMission($id)
    {
        $mission = \App\Models\Mission::find($id);
        if (!$mission) {
            return response()->json(['message' => 'Mission introuvable'], 404);
        }
        $mission->delete();

        return response()->json(['message' => 'Mission supprimée avec succès']);
    }
}
