<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Niveau;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFiliereRequest;
use App\Http\Requests\UpdateFiliereRequest;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FiliereController extends Controller
{
    public function index(): View
    {
        $niveaux = Niveau::cases();

        $countsParNiveau = collect($niveaux)
            ->mapWithKeys(fn (Niveau $niveau): array => [
                'epreuves as epreuves_'.$niveau->value.'_count' => fn (Builder $query): Builder => $query->where('niveau', $niveau->value),
            ])
            ->all();

        $filieres = Filiere::withCount(['epreuves', ...$countsParNiveau])
            ->orderBy('nom')
            ->paginate(15);

        return view('admin.filieres.index', [
            'filieres' => $filieres,
            'niveaux' => $niveaux,
        ]);
    }

    public function create(): View
    {
        return view('admin.filieres.create', ['filiere' => new Filiere]);
    }

    public function store(StoreFiliereRequest $request): RedirectResponse
    {
        Filiere::create($request->validated());

        return redirect()->route('admin.filieres.index')->with('success', 'Filière créée.');
    }

    public function edit(Filiere $filiere): View
    {
        return view('admin.filieres.edit', compact('filiere'));
    }

    public function update(UpdateFiliereRequest $request, Filiere $filiere): RedirectResponse
    {
        $filiere->update($request->validated());

        return redirect()->route('admin.filieres.index')->with('success', 'Filière mise à jour.');
    }

    public function destroy(Filiere $filiere): RedirectResponse
    {
        if ($filiere->epreuves()->exists()) {
            return back()->with('error', 'Supprimez d’abord les épreuves de cette filière.');
        }

        $filiere->delete();

        return redirect()->route('admin.filieres.index')->with('success', 'Filière supprimée.');
    }
}
