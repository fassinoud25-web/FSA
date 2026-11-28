@extends('layouts.app')

@section('title', 'Modifier la matière — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Modifier la matière « {{ $matiere->nom }} »</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            @include('admin.matieres._form')

            @if ($matiere->filieres->isNotEmpty())
                <hr>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="text-body-secondary small me-auto">Épreuves associées :</span>
                    @foreach ($matiere->filieres as $filiere)
                        <a href="{{ route('admin.epreuves.index', ['association' => $filiere->pivot->id]) }}"
                           class="btn btn-sm btn-outline-secondary">
                            {{ $filiere->nom }} — voir les épreuves
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
