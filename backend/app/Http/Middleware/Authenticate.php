<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Aucun redirection pour les API
     */
    protected function redirectTo($request)

    {
        return null;
    }

    /**
     * Réponse JSON si non authentifié
     */
    protected function unauthenticated($request, array $guards)
    {
        return response()->json([
            'error' => 'Non authentifié.'
        ], 401);
    }
}
