@extends('layouts.app')

@section('title', 'Matières — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Matières</h1>
            <p class="text-body-secondary mb-0">Une matière peut apparaître dans plusieurs filières.</p>
        </div>
        <a href="{{ route('admin.matieres.create') }}" class="btn btn-primary">Nouvelle matière</a>
    </div>

    @if ($matieres->isEmpty())
        <div class="alert alert-info">Aucune matière n'est encore enregistrée.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Matière</th>
                        <th scope="col">Code</th>
                        <th scope="col">Filières associées</th>
                        <th scope="col" class="text-end">Épreuves</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($matieres as $matiere)
                        <tr>
                            <td class="fw-semibold">{{ $matiere->nom }}</td>
                            <td><code>{{ $matiere->code }}</code></td>
                            <td>
                                @forelse ($matiere->filieres as $filiere)
                                    <span class="badge text-bg-light border">{{ $filiere->nom }}</span>
                                @empty
                                    <span class="text-body-secondary small">Aucune</span>
                                @endforelse
                            </td>
                            <td class="text-end">{{ $matiere->epreuves_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.matieres.edit', $matiere) }}" class="btn btn-sm btn-outline-primary">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('admin.matieres.destroy', $matiere) }}"
                                      class="d-inline" onsubmit="return confirm('Supprimer cette matière ?');">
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

        {{ $matieres->links() }}
    @endif
@endsection
