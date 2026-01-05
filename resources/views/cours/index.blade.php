@extends('layouts.app')

@section('title','Cours')

@section('content')
    <h1>Cours</h1>

    <a class="btn btn-primary" href="{{ route('cours.create') }}">Create Cours</a>

    @if(isset($cours) && $cours->count())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Code</th>
                    <th>Nombre de crédits</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cours as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->nom_de_cours ?? '-' }}</td>
                        <td>{{ $c->code_de_cours ?? '-' }}</td>
                        <td>{{ $c->nombre_de_credits ?? '-' }}</td>
                        <td class="actions">
                            <a class="btn btn-success" href="{{ route('cours.show', $c->id) }}">View</a>
                            <a class="btn btn-primary" href="{{ route('cours.edit', $c->id) }}">Edit</a>
                            <form method="POST" action="{{ route('cours.destroy', $c->id) }}" onsubmit="return confirm('Delete this cours?')" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No cours found.</p>
    @endif
@endsection
