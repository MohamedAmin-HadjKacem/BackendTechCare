<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    /**
     * Liste tous les techniciens.
     */
    public function index()
    {
        try {
            $techniciens = User::where('role', 'technicien')->get();
            return response()->json($techniciens, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur lors de la récupération des techniciens', 'error' => $e->getMessage()], 500);
        }
    }
    public function show($id)
    {
        try {
            $user = User::where('id', $id)
                        ->where('role', 'technicien')
                        ->firstOrFail();

            return response()->json($user, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'technicien non trouvé ou n\'a pas le rôle technicien',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Créer un nouveau technicien.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'telephone' => 'required|string|max:20',
                'password' => 'required|string|min:6',
            ]);

            $technicien = new User();
            $technicien->name = $validated['name'];
            $technicien->email = $validated['email'];
            $technicien->telephone = $validated['telephone'];
            $technicien->password = bcrypt($validated['password']);
            $technicien->role = 'technicien';
            $technicien->save();

            return response()->json(['message' => 'Technicien créé avec succès', 'technicien' => $technicien]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création du technicien',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mise à jour d'un technicien.
     */
    public function update(Request $request, $id)
{
    try {
        $technicien = User::where('role', 'technicien')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $technicien->id,
            'telephone' => 'sometimes|required|string|max:20',
        ]);

        $technicien->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Technicien mis à jour avec succès',
            'technicien' => $technicien
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Erreur lors de la mise à jour',
            'error' => $e->getMessage()
        ], 500);
    }
}



    /**
     * Suppression d'un technicien.
     */
    public function destroy($id)
    {
        try {
            $technicien = User::where('role', 'technicien')->findOrFail($id);
            $technicien->delete();

            return response()->json(['message' => 'Technicien supprimé avec succès'], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur lors de la suppression', 'error' => $e->getMessage()], 500);
        }
    }
}
