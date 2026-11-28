<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatiereRequest;
use App\Http\Requests\UpdateMatiereRequest;
use App\Models\Filiere;
use App\Models\Matiere;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class MatiereController extends Controller
{
    public function index(): View
    {
        $matieres = Matiere::with('filieres:id,nom')
            ->withCount('epreuves')
            ->orderBy('nom')
            ->paginate(15);

        return view('admin.matieres.index', compact('matieres'));
    }

    public function create(): View
    {
        return view('admin.matieres.create', [
            'matiere' => new Matiere,
            'filieres' => Filiere::orderBy('nom')->pluck('nom', 'id'),
            'selectedFilieres' => [],
        ]);
    }

    public function store(StoreMatiereRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $matiere = Matiere::create(Arr::except($data, 'filieres'));
        $matiere->filieres()->sync($data['filieres'] ?? []);

        return redirect()->route('admin.matieres.index')->with('success', 'Matière créée.');
    }

    public function edit(Matiere $matiere): View
    {
        $matiere->load('filieres');

        return view('admin.matieres.edit', [
            'matiere' => $matiere,
            'filieres' => Filiere::orderBy('nom')->pluck('nom', 'id'),
            'selectedFilieres' => $matiere->filieres->pluck('id')->map(fn (int $id): string => (string) $id)->all(),
        ]);
    }

    public function update(UpdateMatiereRequest $request, Matiere $matiere): RedirectResponse
    {
        $data = $request->validated();

        $matiere->update(Arr::except($data, 'filieres'));
        $matiere->filieres()->sync($data['filieres'] ?? []);

        return redirect()->route('admin.matieres.index')->with('success', 'Matière mise à jour.');
    }

    public function destroy(Matiere $matiere): RedirectResponse
    {
        if ($matiere->epreuves()->exists()) {
            return back()->with('error', 'Supprimez d’abord les épreuves de cette matière.');
        }

        $matiere->delete();

        return redirect()->route('admin.matieres.index')->with('success', 'Matière supprimée.');
    }
}
