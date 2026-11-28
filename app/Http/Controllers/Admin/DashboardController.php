<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Niveau;
use App\Http\Controllers\Controller;
use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\Matiere;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $epreuvesParNiveau = Epreuve::query()
            ->selectRaw('niveau, COUNT(*) as total')
            ->groupBy('niveau')
            ->pluck('total', 'niveau');

        return view('admin.dashboard', [
            'filieresCount' => Filiere::count(),
            'matieresCount' => Matiere::count(),
            'epreuvesCount' => Epreuve::count(),
            'epreuvesParNiveau' => $epreuvesParNiveau,
            'cycles' => $this->cycles($epreuvesParNiveau),
        ]);
    }

    /**
     * @param  Collection<string, mixed>  $epreuvesParNiveau
     * @return array<int, array{id: string, libelle: string, niveaux: array<int, Niveau>, total: int}>
     */
    private function cycles(Collection $epreuvesParNiveau): array
    {
        $cycles = [
            ['id' => 'licences', 'libelle' => 'Licences', 'niveaux' => Niveau::duCycle('licence')],
            ['id' => 'masters', 'libelle' => 'Masters', 'niveaux' => Niveau::duCycle('master')],
        ];

        return array_map(
            fn (array $cycle): array => [...$cycle, 'total' => (int) collect($cycle['niveaux'])
                ->sum(fn (Niveau $niveau): int => (int) $epreuvesParNiveau->get($niveau->value, 0))],
            $cycles,
        );
    }
}
