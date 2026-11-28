@extends('layouts.app')

@section('title', 'Nouvelle épreuve — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Nouvelle épreuve</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            @include('admin.epreuves._form')
        </div>
    </div>
@endsection
