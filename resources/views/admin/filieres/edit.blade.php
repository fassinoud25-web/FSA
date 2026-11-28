@extends('layouts.app')

@section('title', 'Modifier la filière — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Modifier la filière « {{ $filiere->nom }} »</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            @include('admin.filieres._form')
        </div>
    </div>
@endsection
