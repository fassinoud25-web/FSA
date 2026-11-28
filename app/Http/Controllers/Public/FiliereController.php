<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use Illuminate\View\View;

class FiliereController extends Controller
{
    public function show(Filiere $filiere): View
    {
        $associations = FiliereMatiere::where('filiere_id', $filiere->id)
            ->with('matiere:id,nom,code')
            ->withCount('epreuves')
            ->get()
            ->sortBy(fn (FiliereMatiere $association): string => $association->matiere->nom)
            ->values();

        return view('public.filiere', compact('filiere', 'associations'));
    }
}
