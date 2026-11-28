<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Niveau;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEpreuveRequest;
use App\Http\Requests\UpdateEpreuveRequest;
use App\Models\Epreuve;
use App\Models\FiliereMatiere;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EpreuveController extends Controller
{
    public function index(Request $request): View
    {
        $query = Epreuve::with([
            'association.filiere:id,nom,slug',
            'association.matiere:id,nom,code',
        ]);

        $associationId = $request->integer('association');

        if ($associationId > 0) {
            $query->where('filiere_matiere_id', $associationId);
        }

        $niveau = $request->enum('niveau', Niveau::class);

        if ($niveau !== null) {
            $query->where('niveau', $niveau->value);
        }

        $epreuves = $query
            ->orderByDesc('annee')
            ->orderBy('titre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.epreuves.index', [
            'epreuves' => $epreuves,
            'associationId' => $associationId,
            'niveau' => $niveau,
            'niveaux' => Niveau::options(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.epreuves.create', [
            'epreuve' => new Epreuve([
                'filiere_matiere_id' => $request->integer('association') ?: null,
                'niveau' => Niveau::L1,
            ]),
            'associations' => $this->associationOptions(),
            'niveaux' => Niveau::options(),
        ]);
    }

    public function store(StoreEpreuveRequest $request): RedirectResponse
    {
        $data = $request->validated();

        /** @var UploadedFile $fichier */
        $fichier = $request->file('fichier');

        $chemin = $this->storePdf($fichier, (int) $data['annee']);

        Epreuve::create([
            'filiere_matiere_id' => (int) $data['filiere_matiere_id'],
            'titre' => $data['titre'],
            'annee' => (int) $data['annee'],
            'niveau' => $data['niveau'],
            'fichier' => $chemin,
            'nom_original' => $fichier->getClientOriginalName(),
        ]);

        return redirect()->route('admin.epreuves.index')->with('success', 'Épreuve ajoutée.');
    }

    public function edit(Epreuve $epreuve): View
    {
        return view('admin.epreuves.edit', [
            'epreuve' => $epreuve,
            'associations' => $this->associationOptions(),
            'niveaux' => Niveau::options(),
        ]);
    }

    public function update(UpdateEpreuveRequest $request, Epreuve $epreuve): RedirectResponse
    {
        $data = $request->validated();

        $champs = [
            'filiere_matiere_id' => (int) $data['filiere_matiere_id'],
            'titre' => $data['titre'],
            'annee' => (int) $data['annee'],
            'niveau' => $data['niveau'],
        ];

        $ancienFichier = $epreuve->fichier;

        if ($request->hasFile('fichier')) {
            /** @var UploadedFile $fichier */
            $fichier = $request->file('fichier');

            $champs['fichier'] = $this->storePdf($fichier, (int) $data['annee']);
            $champs['nom_original'] = $fichier->getClientOriginalName();
        }

        $epreuve->update($champs);

        if (isset($champs['fichier']) && $ancienFichier !== $champs['fichier']) {
            Storage::disk(config('epreuves.disk'))->delete($ancienFichier);
        }

        return redirect()->route('admin.epreuves.index')->with('success', 'Épreuve mise à jour.');
    }

    public function destroy(Epreuve $epreuve): RedirectResponse
    {
        $epreuve->delete();

        return redirect()->route('admin.epreuves.index')->with('success', 'Épreuve supprimée.');
    }

    private function storePdf(UploadedFile $fichier, int $annee): string
    {
        $chemin = $fichier->storeAs(
            config('epreuves.directory').'/'.$annee,
            Str::random(40).'.pdf',
            config('epreuves.disk'),
        );

        if ($chemin === false) {
            throw new \RuntimeException('Le téléversement du PDF a échoué.');
        }

        return $chemin;
    }

    /**
     * @return Collection<int, FiliereMatiere>
     */
    private function associationOptions(): Collection
    {
        return FiliereMatiere::with([
            'filiere:id,nom',
            'matiere:id,nom,code',
        ])
            ->get()
            ->sortBy(fn (FiliereMatiere $association): string => $association->filiere->nom.' — '.$association->matiere->nom)
            ->values();
    }
}
