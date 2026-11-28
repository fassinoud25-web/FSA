<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use Illuminate\View\View;

class MatiereController extends Controller
{
    public function show(Filiere $filiere, Matiere $matiere): View
    {
        $association = FiliereMatiere::where('filiere_id', $filiere->id)
            ->where('matiere_id', $matiere->id)
            ->firstOrFail();

        $epreuves = $association->epreuves()
            ->orderByDesc('annee')
            ->orderBy('titre')
            ->get();

        return view('public.matiere', [
            'filiere' => $filiere,
            'matiere' => $matiere,
            'epreuvesParAnnee' => $epreuves->groupBy('annee'),
            'epreuvesCount' => $epreuves->count(),
        ]);
    }
}
