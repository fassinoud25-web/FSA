<?php

namespace App\Http\Controllers;

use App\Enums\Niveau;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function niveauDemande(Request $request): ?Niveau
    {
        if (! $request->has('niveau')) {
            return null;
        }

        return Niveau::tryFrom((string) $request->query('niveau')) ?? abort(404);
    }
}
