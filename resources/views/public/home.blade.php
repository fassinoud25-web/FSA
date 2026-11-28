@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
    <div class="p-4 p-md-5 mb-4 rounded bg-body-tertiary">
        <h1 class="display-6 fw-semibold mb-3">Archives des épreuves de la FSA</h1>
        <p class="lead mb-0">
            Retrouvez les anciens sujets d'examen, organisés par filière, matière et année.
            La consultation et le téléchargement sont libres, sans compte.
        </p>
    </div>

    <h2 class="h4 mb-3">Parcourir les filières</h2>

    @if ($filieres->isEmpty())
        <div class="alert alert-info">Les filières seront bientôt disponibles.</div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            @foreach ($filieres as $filiere)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h3 class="h5 card-title mb-2">
                                <a href="{{ route('filieres.show', $filiere) }}" class="text-decoration-none">
                                    {{ $filiere->nom }}
                                </a>
                            </h3>
                            <p class="card-text text-body-secondary small mb-0">
                                {{ $filiere->description ?? 'Découvrez les matières et les épreuves disponibles.' }}
                            </p>
                        </div>
                        <div class="card-footer d-flex justify-content-between small text-body-secondary">
                            <span>{{ $filiere->matieres_count }} matière{{ $filiere->matieres_count > 1 ? 's' : '' }}</span>
                            <span>{{ $filiere->epreuves_count }} épreuve{{ $filiere->epreuves_count > 1 ? 's' : '' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
