@extends('layouts.app')

@section('title', 'Épreuves — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Épreuves</h1>
            <p class="text-body-secondary mb-0">Ajout, remplacement et suppression des PDF.</p>
        </div>
        <a href="{{ route('admin.epreuves.create') }}" class="btn btn-primary">Nouvelle épreuve</a>
    </div>

    <form method="GET" action="{{ route('admin.epreuves.index') }}" class="row g-2 align-items-end mb-3">
        @if ($associationId > 0)
            <input type="hidden" name="association" value="{{ $associationId }}">
        @endif
        <div class="col-auto">
            <label for="niveau" class="form-label small mb-1">Niveau</label>
            <select id="niveau" name="niveau" class="form-select form-select-sm">
                <option value="">Tous les niveaux</option>
                @foreach ($niveaux as $valeur => $libelle)
                    <option value="{{ $valeur }}" @selected($niveau?->value === $valeur)>{{ $libelle }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-outline-primary">Filtrer</button>
        </div>
        @if ($niveau)
            <div class="col-auto">
                <a href="{{ route('admin.epreuves.index', $associationId > 0 ? ['association' => $associationId] : []) }}"
                   class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
            </div>
        @endif
    </form>

    @if ($associationId > 0)
        <div class="alert alert-light border d-flex justify-content-between align-items-center">
            <span>Une association est sélectionnée : seules ses épreuves sont affichées.</span>
            <a href="{{ route('admin.epreuves.index') }}" class="btn btn-sm btn-outline-secondary">Tout afficher</a>
        </div>
    @endif

    @if ($epreuves->isEmpty())
        <div class="alert alert-info">Aucune épreuve n'est encore enregistrée.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Filière / matière</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Niveau</th>
                        <th scope="col" class="text-end">Année</th>
                        <th scope="col">Fichier</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($epreuves as $epreuve)
                        <tr>
                            <td class="small">
                                <a href="{{ route('filieres.matieres.show', [$epreuve->association->filiere, $epreuve->association->matiere]) }}"
                                   class="text-decoration-none">
                                    {{ $epreuve->association->filiere->nom }} — {{ $epreuve->association->matiere->nom }}
                                </a>
                            </td>
                            <td class="fw-semibold">{{ $epreuve->titre }}</td>
                            <td><span class="badge text-bg-secondary">{{ $epreuve->niveau->value }}</span></td>
                            <td class="text-end">{{ $epreuve->annee }}</td>
                            <td class="small text-body-secondary">{{ $epreuve->nom_original }}</td>
                            <td class="text-end">
                                <a href="{{ route('epreuves.download', $epreuve) }}" class="btn btn-sm btn-outline-success">
                                    Télécharger
                                </a>
                                <a href="{{ route('admin.epreuves.edit', $epreuve) }}" class="btn btn-sm btn-outline-primary">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('admin.epreuves.destroy', $epreuve) }}"
                                      class="d-inline" onsubmit="return confirm('Supprimer cette épreuve et son PDF ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $epreuves->links() }}
    @endif
@endsection
