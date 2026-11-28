@extends('layouts.app')

@section('title', 'Modifier l’épreuve — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Modifier l’épreuve « {{ $epreuve->titre }} »</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            @include('admin.epreuves._form')
        </div>
    </div>
@endsection
