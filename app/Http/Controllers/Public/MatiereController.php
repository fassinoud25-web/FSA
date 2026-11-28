<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MatiereController extends Controller
{
    public function show(Filiere $filiere, Matiere $matiere, Request $request): View
    {
        $niveau = $this->niveauDemande($request);

        $association = FiliereMatiere::where('filiere_id', $filiere->id)
            ->where('matiere_id', $matiere->id)
            ->firstOrFail();

        $query = $association->epreuves();

        if ($niveau !== null) {
            $query->where('niveau', $niveau->value);
        }

        $epreuves = $query
            ->orderByDesc('annee')
            ->orderBy('titre')
            ->get();

        return view('public.matiere', [
            'filiere' => $filiere,
            'matiere' => $matiere,
            'niveau' => $niveau,
            'epreuvesParAnnee' => $epreuves->groupBy('annee'),
            'epreuvesCount' => $epreuves->count(),
        ]);
    }
}
