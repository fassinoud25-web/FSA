@extends('layouts.app')

@section('title', 'Filières — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Filières</h1>
            <p class="text-body-secondary mb-0">Organisation des parcours de la FSA.</p>
        </div>
        <a href="{{ route('admin.filieres.create') }}" class="btn btn-primary">Nouvelle filière</a>
    </div>

    @if ($filieres->isEmpty())
        <div class="alert alert-info">Aucune filière n'est encore enregistrée.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Description</th>
                        <th scope="col">Niveaux</th>
                        <th scope="col" class="text-end">Épreuves</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filieres as $filiere)
                        <tr>
                            <td class="fw-semibold">{{ $filiere->nom }}</td>
                            <td><code>{{ $filiere->slug }}</code></td>
                            <td class="text-body-secondary small">{{ $filiere->description ?? '—' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($niveaux as $niveau)
                                        @php($total = $filiere->{'epreuves_'.$niveau->value.'_count'})
                                        <a href="{{ route('admin.epreuves.index', ['niveau' => $niveau->value]) }}"
                                           class="badge {{ $total > 0 ? 'text-bg-secondary' : 'text-bg-light border text-body-secondary' }} text-decoration-none"
                                           title="{{ $niveau->libelle() }} : {{ $total }} épreuve{{ $total > 1 ? 's' : '' }}">
                                            {{ $niveau->value }} · {{ $total }}
                                        </a>
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-end">{{ $filiere->epreuves_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.filieres.edit', $filiere) }}" class="btn btn-sm btn-outline-primary">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('admin.filieres.destroy', $filiere) }}"
                                      class="d-inline" onsubmit="return confirm('Supprimer cette filière ?');">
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

        {{ $filieres->links() }}
    @endif
@endsection
