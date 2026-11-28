<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FiliereController extends Controller
{
    public function show(Filiere $filiere, Request $request): View
    {
        $niveau = $this->niveauDemande($request);

        $query = FiliereMatiere::where('filiere_id', $filiere->id)
            ->with('matiere:id,nom,code')
            ->withCount([
                'epreuves as epreuves_filtrees_count' => function (Builder $query) use ($niveau): void {
                    if ($niveau !== null) {
                        $query->where('niveau', $niveau->value);
                    }
                },
            ]);

        if ($niveau !== null) {
            $query->whereHas('epreuves', function (Builder $query) use ($niveau): void {
                $query->where('niveau', $niveau->value);
            });
        }

        $associations = $query->get()
            ->sortBy(fn (FiliereMatiere $association): string => $association->matiere->nom)
            ->values();

        return view('public.filiere', compact('filiere', 'associations', 'niveau'));
    }
}
