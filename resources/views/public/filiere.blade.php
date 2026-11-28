@extends('layouts.app')

@section('title', $filiere->nom.' — '.config('app.name'))

@section('content')
    <nav aria-label="Fil d'Ariane" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $filiere->nom }}</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h3 mb-2">{{ $filiere->nom }}</h1>
        @if ($filiere->description)
            <p class="text-body-secondary mb-0">{{ $filiere->description }}</p>
        @endif
    </div>

    <h2 class="h5 mb-3">Matières disponibles</h2>

    @if ($associations->isEmpty())
        <div class="alert alert-info">Aucune matière n'est encore associée à cette filière.</div>
    @else
        <div class="list-group shadow-sm">
            @foreach ($associations as $association)
                <a href="{{ route('filieres.matieres.show', [$filiere, $association->matiere]) }}"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3">
                    <span>
                        <span class="fw-semibold">{{ $association->matiere->nom }}</span>
                        <small class="text-body-secondary ms-2">{{ $association->matiere->code }}</small>
                    </span>
                    <span class="badge text-bg-secondary rounded-pill">
                        {{ $association->epreuves_count }} épreuve{{ $association->epreuves_count > 1 ? 's' : '' }}
                    </span>
                </a>
            @endforeach
        </div>
    @endif
@endsection
