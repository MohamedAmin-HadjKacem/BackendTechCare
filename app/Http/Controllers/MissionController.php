<?php

namespace App\Http\Controllers;
use App\Models\Mission;
use App\Models\User;

use App\Models\Technicien;
use Carbon\Carbon;

use Illuminate\Http\Request;

use function App\Models\technicien;

class MissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            // Récupérer les missions associées uniquement aux utilisateurs ayant le rôle 'technicien'
            $missions = Mission::whereHas('user', function ($query) {
                $query->where('role', 'technicien');
            })
            ->with('user') // Charger les infos du technicien
            ->get();

            return response()->json([
                'success' => true,
                'message' => 'Missions des techniciens récupérées avec succès.',
                'data' => $missions
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des missions des techniciens.',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $techniciens = User::where('role', 'technicien');

            return response()->json([
                'success' => true,
                'message' => 'Techniciens récupérés avec succès.',
                'data' => $techniciens
            ], 200); // Code 200 : OK
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la récupération des techniciens.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            // Validation des données de la requête
            $request->validate([
                'client' => 'required|string|max:255',
                'lieu' => 'required|string|max:255',
                'dateDeb' => 'required|before:tomorrow',
                'dateFin' => 'required',
                'etat' => 'required',
                'commentaires' => 'required',
                'description' => 'required',
            ]);

            // Conversion des dates au format MySQL
            $dateDeb = Carbon::parse($request->dateDeb)->format('Y-m-d H:i:s');
            $dateFin = Carbon::parse($request->dateFin)->format('Y-m-d H:i:s');

            // Création de la mission
            $mission = Mission::create([
                'client' => $request->client,
                'lieu' => $request->lieu,
                'dateDeb' => $dateDeb,
                'dateFin' => $dateFin,
                'etat' => $request->etat,
                'commentaires' => $request->commentaires,
                'description' => $request->description,
            ]);

            // Retourner une réponse JSON en cas de succès
            return response()->json([
                'success' => true,
                'message' => 'Mission ajoutée avec succès.',
                'data' => $mission
            ], 201); // Code 201 : Created
        } catch (\Exception $e) {
            // Retourner une réponse JSON en cas d'erreur
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la création de la mission.',
                'error' => $e->getMessage()
            ], 500); // Code 500 : Internal Server Error
        }
    }

   // return redirect()->route('missions.index')->with('success', 'Mission ajoutée avec succès.');

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $mission = Mission::findOrFail($id);

            $techniciens = Technicien::all();

            return response()->json([
                'success' => true,
                'message' => 'Mission et techniciens récupérés avec succès.',
                'data' => [
                    'mission' => $mission,
                    'techniciens' => $techniciens
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la récupération des données.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id)
    // {
    //     try {
    //         $mission = Mission::findOrFail($id);

    //         $request->validate([
    //             'nom_installation' => 'required|string|max:255',
    //             'nom_client' => 'required|string|max:255',
    //             'adresse_client' => 'required|string|max:255',
    //             'numero_client' => 'required|string|max:15',
    //             'date_ouverture' => 'required|date|before:tomorrow',
    //             'statut' => 'required|in:assignée,non assignée',
    //             'technicien_id' => 'nullable|exists:techniciens,id',
    //         ]);

    //         $mission->update($request->all());

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Mission mise à jour avec succès.',
    //             'data' => $mission
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Une erreur est survenue lors de la mise à jour de la mission.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {

            $mission = Mission::findOrFail($id);

            $mission->delete();


            return response()->json([
                'success' => true,
                'message' => 'Mission supprimée avec succès.'
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression de la mission.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function addTech(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|integer|exists:missions,id',
                'technicien_id' => 'required|integer|exists:users,id',
            ]);

            // Vérifie que l'utilisateur est bien un technicien
            $technicien = User::where('id', $request->technicien_id)
                              ->where('role', 'technicien')
                              ->first();

            if (!$technicien) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le technicien spécifié n\'existe pas ou n\'a pas le rôle approprié.',
                ], 404);
            }

            $mission = Mission::findOrFail($request->id);
            $mission->technicien_id = $technicien->id;
            $mission->save();

            return response()->json([
                'success' => true,
                'message' => 'Technicien affecté à la mission avec succès.',
                'data' => $mission,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'affectation du technicien.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
