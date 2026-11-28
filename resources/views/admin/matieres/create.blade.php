@extends('layouts.app')

@section('title', 'Nouvelle matière — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Nouvelle matière</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            @include('admin.matieres._form')
        </div>
    </div>
@endsection
