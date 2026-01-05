@extends('layouts.app')

@section('title','Cours')

@section('content')
    <h1>Cours #{{ $cours->id }}</h1>

    <p><strong>Nom de cours:</strong> {{ $cours->nom_de_cours }}</p>
    <p><strong>Code de cours:</strong> {{ $cours->code_de_cours }}</p>
    <p><strong>Nombre de crédits:</strong> {{ $cours->nombre_de_credits }}</p>

    <p>
        <a href="{{ route('cours.edit', $cours->id) }}">Edit</a> |
        <a href="{{ route('cours.index') }}">Back to list</a>
    </p>
@endsection