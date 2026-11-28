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
