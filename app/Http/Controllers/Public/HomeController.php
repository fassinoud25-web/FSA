<?php

namespace App\Http\Controllers\Public;

use App\Enums\Niveau;
use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $niveau = $this->niveauDemande($request);

        $filieres = collect();

        if ($niveau !== null) {
            $filieres = Filiere::query()
                ->whereHas('epreuves', function (Builder $query) use ($niveau): void {
                    $query->where('niveau', $niveau->value);
                })
                ->withCount([
                    'matieres as matieres_filtrees_count' => function (Builder $query) use ($niveau): void {
                        $query->whereHas('epreuves', function (Builder $query) use ($niveau): void {
                            $query->where('niveau', $niveau->value);
                        });
                    },
                    'epreuves as epreuves_filtrees_count' => function (Builder $query) use ($niveau): void {
                        $query->where('niveau', $niveau->value);
                    },
                ])
                ->orderBy('nom')
                ->get();
        }

        return view('public.home', [
            'filieres' => $filieres,
            'niveau' => $niveau,
            'cycles' => [
                ['id' => 'licences', 'libelle' => 'Licences', 'niveaux' => Niveau::duCycle('licence')],
                ['id' => 'masters', 'libelle' => 'Masters', 'niveaux' => Niveau::duCycle('master')],
            ],
        ]);
    }
}
