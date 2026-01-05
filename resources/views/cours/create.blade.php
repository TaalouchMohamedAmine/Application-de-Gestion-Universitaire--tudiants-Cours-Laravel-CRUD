@extends('layouts.app')

@section('title','Create Cours')

@section('content')
    <h1>Create Cours</h1>

    @if($errors->any())
        <div style="color:#b91c1c;margin-bottom:10px">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('cours.store') }}">
        @csrf
        <div>
            <label>Nom de cours</label><br>
            <input type="text" name="nom_de_cours" value="{{ old('nom_de_cours') }}">
        </div>
        <div>
            <label>Code de cours</label><br>
            <input type="text" name="code_de_cours" value="{{ old('code_de_cours') }}">
        </div>
        <div>
            <label>Nombre de crédits</label><br>
            <input type="number" name="nombre_de_credits" value="{{ old('nombre_de_credits') }}">
        </div>
        <div style="margin-top:10px">
            <button type="submit">Create</button>
            <a href="{{ route('cours.index') }}">Cancel</a>
        </div>
    </form>
@endsection