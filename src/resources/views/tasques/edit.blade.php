@extends('layouts.base')
@section('content')
<h1>Editar tasca</h1>
<form method="POST" action="{{ route('tasques.update', $tasca) }}">
    @csrf
    <input type="text" name="title" value="{{ $tasca->title }}" required>
    <br><br>

    <textarea name="description">{{ $tasca->description }}</textarea>
    <br><br>

    <label>Categoria:</label>
    <select name="categoria_id">
        <option value="">Sense categoria</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @if($tasca->categoria_id == $c->id) selected @endif>
                {{ $c->name }}
            </option>
        @endforeach
    </select>
    <br><br>
    <button type="submit">Actualitzar</button>
</form>
@endsection
