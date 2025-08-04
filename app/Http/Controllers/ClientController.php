<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\MissionAssigned;

class ClientController extends Controller
{
    /**
     * Affiche une liste des clients.
     */
    public function index()
    {
        try {
            $clients = User::where('role', 'client')->get();
            return response()->json($clients, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur lors de la récupération des clients', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Prépare les données pour créer un nouveau client.
     */
    public function create()
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Prêt pour créer un nouveau client.',
                'data' => [
                    'exemple_nom' => 'mohammed',
                    'exemple_email' => 'mohamed1@gmail.com',
                    'exemple_telephone' => '+21612345678',
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la préparation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Enregistre un nouveau client.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'telephone' => 'required|string|max:20',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();

            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->telephone = $data['telephone'];
            $user->password = bcrypt($data['password']);
            $user->role = 'client';
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Client créé avec succès',
                'client' => $user
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du client',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Affiche un client spécifique avec ses missions.
     */
    public function show($id)
    {
        try {
            $user = User::where('id', $id)
                        ->where('role', 'client')
                        ->firstOrFail();

            return response()->json($user, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Client non trouvé ou n\'a pas le rôle client',
                'error' => $e->getMessage()
            ], 404);
        }
    }


    /**
     * Met à jour les informations d'un client.
     */
    public function update(Request $request)
    {
        $id = $request->input('id');
        try {
            $validatedData = $request->validate([
                'nom' => 'required|string|max:255',
                'email' => 'required|email|unique:clients,email,' . $id,
                'telephone' => 'nullable|string|max:20',
            ]);

            $client = Client::findOrFail($id);
            $client->update($validatedData);

            return response()->json(['message' => 'Client mis à jour avec succès', 'client' => $client], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur lors de la mise à jour du client', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Supprime un client.
     */
    public function destroy($id)
    {
        try {
            $client = Client::findOrFail($id);
            $client->delete();

            return response()->json(['message' => 'Client supprimé avec succès'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur lors de la suppression du client', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Permet au client de sélectionner une mission et un technicien.
     */
    public function assignMission(Request $request, $clientId)
    {
        try {
            $validatedData = $request->validate([
                'nom_installation' => 'required|string|max:255',
                'date_ouverture' => 'required|date|before_or_equal:today',
                'technicien_id' => 'required|exists:techniciens,id',
            ]);

            $client = Client::findOrFail($clientId);

            $technicienDisponible = Mission::where('technicien_id', $validatedData['technicien_id'])
                ->where('statut', 'assignée')
                ->doesntExist();

            if (!$technicienDisponible) {
                return response()->json(['message' => 'Technicien non disponible'], 400);
            }

            $mission = new Mission($validatedData);
            $mission->statut = 'assignée';
            $client->missions()->save($mission);

            $details = [
                'nom_client' => $client->nom,
                'nom_installation' => $mission->nom_installation,
                'date_ouverture' => $mission->date_ouverture,
                'nom_technicien' => 'rimeh', // Ici tu pourrais mettre dynamique aussi
            ];

            Mail::to('rimehellouzi114@gmail.com')->send(new MissionAssigned($details));

            return response()->json(['message' => 'Mission assignée avec succès', 'mission' => $mission], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur lors de l\'assignation de la mission', 'error' => $e->getMessage()], 500);
        }
    }
}
