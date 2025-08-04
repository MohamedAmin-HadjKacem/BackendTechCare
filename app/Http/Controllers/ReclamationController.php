<?php
namespace App\Http\Controllers;

use App\Models\Reclamation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function getByTelephone($telephone)
{
    try {
        $reclamations = Reclamation::where('telephone', $telephone)->with('technicien')->get();

        if ($reclamations->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune réclamation trouvée pour ce numéro.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Réclamations récupérées avec succès.',
            'data' => $reclamations
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la récupération.',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function index()
{
    try {
            $reclamations = Reclamation::where(function ($query) {
                $query->whereHas('technicien', function ($subQuery) {
                    $subQuery->where('role', 'technicien');
                })->orWhereNull('technicien_id');
            })->with('technicien')->get();

            return response()->json([
                'success' => true,
                'message' => 'Réclamations récupérées avec succès.',
                'data' => $reclamations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération.',
                'error' => $e->getMessage()
            ], 500);
        }
}


    public function create()
    {
        try {
            $techniciens = User::where('role', 'technicien')->get();

            return response()->json([
                'success' => true,
                'message' => 'Techniciens récupérés avec succès.',
                'data' => $techniciens
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur récupération techniciens.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_client' => 'required|string|max:255',
            'adress' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'adress_email' => 'required|email|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
        ]);

        $validated['etat'] = 'en attente';
        $validated['datedeb'] = Carbon::now();
        $validated['datefin'] = Carbon::now(); // ajoute la date du jour

        $reclamation = Reclamation::create($validated);

        return response()->json($reclamation, 201);
    }


    public function edit($id)
    {
        try {
            $reclamation = Reclamation::findOrFail($id);
            $techniciens = User::where('role', 'technicien')->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'reclamation' => $reclamation,
                    'techniciens' => $techniciens
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de récupération.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $reclamation = Reclamation::findOrFail($id);
            $reclamation->delete();

            return response()->json([
                'success' => true,
                'message' => 'Réclamation supprimée avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de suppression.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function terminerReclamation($id)
{
    try {
        $reclamation = Reclamation::findOrFail($id);
        $reclamation->etat = 'terminée';
        $reclamation->save();

        return response()->json([
            'success' => true,
            'message' => 'Réclamation mise à jour avec succès.',
            'data' => $reclamation
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour de l\'état.',
            'error' => $e->getMessage()
        ], 500);
    }
}


    public function addTech(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|integer|exists:reclamations,id',
                'technicien_id' => 'required|integer|exists:users,id',
            ]);

            $technicien = User::where('id', $request->technicien_id)
                              ->where('role', 'technicien')
                              ->first();

            if (!$technicien) {
                return response()->json([
                    'success' => false,
                    'message' => 'Technicien introuvable ou rôle incorrect.'
                ], 404);
            }

            $reclamation = Reclamation::findOrFail($request->id);
            $reclamation->technicien_id = $technicien->id;
            $reclamation->etat = 'en cours';

            $reclamation->save();

            return response()->json([
                'success' => true,
                'message' => 'Technicien affecté avec succès.',
                'data' => $reclamation
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur affectation.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function countEnAttente()
{
    $count = Reclamation::where('etat', 'en attente')->count();
    return response()->json(['count' => $count]);
}

public function repartitionParType()
{
    $types = ['urgent', 'normal', 'basse'];
    $values = [];

    foreach ($types as $type) {
        $values[] = Reclamation::where('commentaire', $type)->count();
    }

    return response()->json([
        'labels' => ['Urgent', 'Normal', 'Basse priorité'],
        'values' => $values
    ]);
}

public function repartitionParEtat()
{
    $labels = ['Terminée', 'En cours', 'En attente'];
    $values = [
        Reclamation::where('etat', 'terminée')->count(),
        Reclamation::where('etat', 'en cours')->count(),
        Reclamation::where('etat', 'en attente')->count(),
    ];

    return response()->json([
        'labels' => $labels,
        'values' => $values
    ]);
}

public function evolutionParSemaine()
{
    $labels = ['Semaine 1', 'Semaine 2', 'Semaine 3', 'Semaine 4'];
    $values = [];

    foreach (range(0, 3) as $week) {
        $start = \Carbon\Carbon::now()->subWeeks($week + 1);
        $end = \Carbon\Carbon::now()->subWeeks($week);
        $count = Reclamation::whereBetween('created_at', [$start, $end])->count();
        array_unshift($values, $count);
    }

    return response()->json([
        'labels' => $labels,
        'values' => $values
    ]);
}

public function reclamationsParMois()
{
    $labels = [];
    $values = [];

    for ($i = 3; $i >= 0; $i--) {
        $month = \Carbon\Carbon::now()->subMonths($i);
        $count = Reclamation::whereMonth('created_at', $month->month)
                            ->whereYear('created_at', $month->year)
                            ->count();

        $labels[] = $month->format('M');
        $values[] = $count;
    }

    return response()->json([
        'labels' => $labels,
        'values' => $values
    ]);
}

public function reclamationsParTechnicien()
{
    try {
        $techniciens = User::where('role', 'technicien')
            ->withCount('reclamations') // => utilise la relation dans User
            ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'data' => $techniciens
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur récupération des réclamations par technicien.',
            'error' => $e->getMessage()
        ], 500);
    }
}


}
