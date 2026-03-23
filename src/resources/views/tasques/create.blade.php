@extends('layouts.base')
@section('content')
<h1>Nova tasca</h1>
<form method="POST" action="{{ route('tasques.store') }}">
    @csrf
    <input type="text" name="title" placeholder="Títol" required>
    <br><br>

    <textarea name="description" placeholder="Descripció"></textarea>
    <br><br>

    <label>Categoria:</label>
    <select name="categoria_id">
        <option value="">Sense categoria</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select>
    <br><br>
    <button type="submit">Guardar</button>
</form>
@endsection
