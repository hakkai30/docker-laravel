@extends('layouts.base')
@section('content')
    <h1>Editar Categoria</h1>
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')
        <input type="text" name="name" value="{{ $category->name }}" required>
        <button type="submit">Actualitzar</button>
    </form>
    <br>
    <a href="{{ route('categories.index') }}">Tornar enrere</a>
@endsection
