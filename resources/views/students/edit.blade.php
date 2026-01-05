@extends('layouts.app')

@section('title','Edit Student')

@section('content')
    <h1>Edit Student</h1>

    @if($errors->any())
        <div style="color:#b91c1c;margin-bottom:10px">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Prenom</label><br>
            <input type="text" name="prenom" value="{{ old('prenom', $student->prenom) }}">
        </div>
        <div>
            <label>Nom</label><br>
            <input type="text" name="nom" value="{{ old('nom', $student->nom) }}">
        </div>
        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email', $student->email) }}">
        </div>
        <div>
            <label>Date de naissance</label><br>
            <input type="date" name="date_de_naissance" value="{{ old('date_de_naissance', $student->date_de_naissance) }}">
        </div>
        <div>
            <label>Cours ID</label><br>
            <input type="number" name="cours_id" value="{{ old('cours_id', $student->cours_id) }}">
        </div>
        <div style="margin-top:10px">
            <button type="submit">Update</button>
            <a href="{{ route('students.index') }}">Cancel</a>
        </div>
    </form>
@endsection