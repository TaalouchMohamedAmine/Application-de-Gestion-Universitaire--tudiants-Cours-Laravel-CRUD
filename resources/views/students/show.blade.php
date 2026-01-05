@extends('layouts.app')

@section('title','Student')

@section('content')
    <h1>Student #{{ $student->id }}</h1>

    <p><strong>Prenom:</strong> {{ $student->prenom }}</p>
    <p><strong>Nom:</strong> {{ $student->nom }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Date de naissance:</strong> {{ $student->date_de_naissance }}</p>
    <p><strong>Cours ID:</strong> {{ $student->cours_id }}</p>

    <p>
        <a href="{{ route('students.edit', $student->id) }}">Edit</a> |
        <a href="{{ route('students.index') }}">Back to list</a>
    </p>
@endsection