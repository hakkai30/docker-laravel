@extends('layouts.base')

@section('content')
    <h1>Llista de tasques</h1>
    <a href="{{ route('tasques.create') }}">Nova tasca</a>
    <br><br>

    <ul>
        @foreach ($tasques as $t)
            <li>
                <strong>{{ $t->title }}</strong> <br>
                <small>
                    Categoria: <b>{{ $t->categoria->name ?? 'Sense categoria' }}</b>
                </small>
                <br>
                <a href="{{ route('tasques.edit', $t) }}">Editar</a> |
                <a href="{{ route('tasques.destroy', $t) }}" onclick="return confirm('Segur?')">Eliminar</a>
            </li>
            <hr>
        @endforeach
    </ul>

    <br>
    <a href="{{ route('categories.index') }}">Gestionar Categories</a>
@endsection
