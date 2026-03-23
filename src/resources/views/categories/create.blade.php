@extends('layouts.base')
@section('content')
    <h1>Nova Categoria</h1>
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Nom de la categoria" required>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('categories.index') }}">Tornar enrere</a>
@endsection
