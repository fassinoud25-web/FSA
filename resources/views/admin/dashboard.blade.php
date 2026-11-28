@extends('layouts.app')

@section('title', 'Tableau de bord — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Tableau de bord</h1>
            <p class="text-body-secondary mb-0">Vue d'ensemble des contenus de la plateforme.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card text-bg-light h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-body-secondary">Filières</h2>
                    <p class="display-6 mb-0">{{ $filieresCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card text-bg-light h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-body-secondary">Matières</h2>
                    <p class="display-6 mb-0">{{ $matieresCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card text-bg-light h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-body-secondary">Épreuves</h2>
                    <p class="display-6 mb-0">{{ $epreuvesCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="h5 mb-3">Cycles et niveaux</h2>

    <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
        @foreach ($cycles as $cycle)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <h3 class="h6 mb-1">{{ $cycle['libelle'] }}</h3>
                                <p class="text-body-secondary small mb-0">
                                    {{ $cycle['total'] }} épreuve{{ $cycle['total'] > 1 ? 's' : '' }}
                                </p>
                            </div>
                            <span class="badge text-bg-primary rounded-pill">{{ $cycle['total'] }}</span>
                        </div>

                        <div class="list-group list-group-flush mt-3">
                            @foreach ($cycle['niveaux'] as $niveau)
                                <a href="{{ route('admin.epreuves.index', ['niveau' => $niveau->value]) }}"
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                    <span>
                                        {{ $niveau->libelle() }}
                                        <small class="text-body-secondary ms-1">{{ $niveau->value }}</small>
                                    </span>
                                    <span class="badge text-bg-light border">
                                        {{ $epreuvesParNiveau->get($niveau->value, 0) }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="{{ route('admin.filieres.index') }}">
            Gérer les filières
        </a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.matieres.index') }}">
            Gérer les matières et leurs filières
        </a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.epreuves.index') }}">
            Gérer les épreuves et les PDF
        </a>
        <a class="list-group-item list-group-item-action" href="{{ route('home') }}">
            Voir le site public
        </a>
    </div>
@endsection
