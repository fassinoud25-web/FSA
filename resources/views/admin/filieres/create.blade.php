@extends('layouts.app')

@section('title', 'Nouvelle filière — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Nouvelle filière</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            @include('admin.filieres._form')
        </div>
    </div>
@endsection
