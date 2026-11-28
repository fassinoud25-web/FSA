@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
    <div class="p-4 p-md-5 mb-4 rounded bg-body-tertiary">
        <h1 class="display-6 fw-semibold mb-3">Archives des épreuves de la FSA</h1>
        <p class="lead mb-0">
            Retrouvez les anciens sujets d'examen, organisés par cycle, niveau, filière, matière et année.
            La consultation et le téléchargement sont libres, sans compte.
        </p>
    </div>

    @if ($niveau === null)
        <h2 class="h4 mb-3">Choisir un niveau</h2>

        <div class="row row-cols-1 row-cols-md-2 g-3">
            @foreach ($cycles as $cycle)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <button class="btn btn-outline-primary w-100 d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#cycle-{{ $cycle['id'] }}"
                                    aria-expanded="false" aria-controls="cycle-{{ $cycle['id'] }}">
                                <span>{{ $cycle['libelle'] }}</span>
                                <span class="chevron" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none"
                                         stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="m5 7.5 5 5 5-5"/>
                                    </svg>
                                </span>
                            </button>

                            <div class="collapse mt-3" id="cycle-{{ $cycle['id'] }}">
                                <div class="list-group">
                                    @foreach ($cycle['niveaux'] as $niveauDisponible)
                                        <a href="{{ route('home', ['niveau' => $niveauDisponible->value]) }}"
                                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                            <span>{{ $niveauDisponible->libelle() }}</span>
                                            <span class="badge text-bg-secondary">{{ $niveauDisponible->value }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <p class="text-body-secondary small text-uppercase mb-1">
                    {{ $niveau->cycle() === 'licence' ? 'Licences' : 'Masters' }}
                </p>
                <h2 class="h4 mb-0">Filières — {{ $niveau->libelle() }}</h2>
            </div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">Changer de niveau</a>
        </div>

        @if ($filieres->isEmpty())
            <div class="alert alert-info">Aucune filière n'est encore disponible pour ce niveau.</div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                @foreach ($filieres as $filiere)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h3 class="h5 card-title mb-2">
                                    <a href="{{ route('filieres.show', ['filiere' => $filiere, 'niveau' => $niveau->value]) }}"
                                       class="text-decoration-none">
                                        {{ $filiere->nom }}
                                    </a>
                                </h3>
                                <p class="card-text text-body-secondary small mb-0">
                                    {{ $filiere->description ?? 'Découvrez les matières et les épreuves disponibles.' }}
                                </p>
                            </div>
                            <div class="card-footer d-flex justify-content-between small text-body-secondary">
                                <span>{{ $filiere->matieres_filtrees_count }} matière{{ $filiere->matieres_filtrees_count > 1 ? 's' : '' }}</span>
                                <span>{{ $filiere->epreuves_filtrees_count }} épreuve{{ $filiere->epreuves_filtrees_count > 1 ? 's' : '' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
@endsection
