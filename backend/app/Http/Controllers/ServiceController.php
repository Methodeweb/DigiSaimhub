<?php

namespace App\Http\Controllers\Api; // Important : Utiliser le bon namespace

use App\Http\Controllers\Controller;
use App\Models\Service; // Assurez-vous d'avoir le modèle Service
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Retourne la liste de tous les services actifs.
     * Accessible via la route GET /api/services
     */
    public function index()
    {
        // 1. Récupérer tous les services actifs (où is_active est true)
        // La méthode ::all() est simple, mais filtrer par 'is_active' est une bonne pratique.
        $services = Service::where('is_active', true)->get();

        // 2. Vérifier si des services existent
        if ($services->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Aucun service actif trouvé.',
                'data' => []
            ], 200);
        }

        // 3. Retourner la réponse structurée en JSON
        return response()->json([
            'status' => 'success',
            'message' => 'Liste des services récupérée avec succès.',
            // Utilisation de la collection pour retourner les données
            'data' => $services
        ], 200);
    }

    // Ici, vous pourriez ajouter d'autres méthodes comme show(id), store(), update(), etc.
}