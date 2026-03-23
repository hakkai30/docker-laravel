@extends('layouts.base')

@section('content')
    <h1>Llista de categories</h1>
    <a href="{{ route('categories.create') }}">Nova categoria</a>
    <br><br>
    <ul>
        @foreach ($categories as $c)
        <li>
            <strong>{{ $c->name }}</strong>
            <a href="{{ route('categories.edit', $c) }}">Editar</a>
            <form action="{{ route('categories.destroy', $c) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Segur?')">Eliminar</button>
            </form>
        </li>
        @endforeach
    </ul>
    <br>
    <a href="{{ route('tasques.index') }}">Tornar a les tasques</a>
@endsection
