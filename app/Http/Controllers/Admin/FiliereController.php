<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFiliereRequest;
use App\Http\Requests\UpdateFiliereRequest;
use App\Models\Filiere;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FiliereController extends Controller
{
    public function index(): View
    {
        $filieres = Filiere::withCount('epreuves')
            ->orderBy('nom')
            ->paginate(15);

        return view('admin.filieres.index', compact('filieres'));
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
