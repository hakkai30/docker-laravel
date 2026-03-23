<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Mostrar la llista de categories
     */
    public function index()
    {
        $categories = Categoria::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Mostrar el formulari per crear una nova categoria
     */
    public function create()
    {
        // AQUÍ ESTABA EL ERROR: Ahora sí le decimos que muestre la vista
        return view('categories.create');
    }

    /**
     * Guardar la nova categoria a la base de dades
     */
    public function store(Request $request)
    {
        // 1. Validar que el nom no estigui buit
        $request->validate([
            'name' => 'required|max:150'
        ]);

        // 2. Guardar a la BD
        Categoria::create($request->only('name'));

        // 3. Tornar a la llista
        return redirect()->route('categories.index');
    }

    /**
     * Mostrar una categoria (no ho fem servir en aquest CRUD)
     */
    public function show(Categoria $categoria)
    {
        //
    }

    /**
     * Mostrar el formulari per editar
     */
    public function edit(Categoria $category) // Canviat a $category pel Route Binding
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Actualitzar la categoria a la BD
     */
    public function update(Request $request, Categoria $category)
    {
        $request->validate([
            'name' => 'required|max:150'
        ]);

        $category->update($request->only('name'));

        return redirect()->route('categories.index');
    }

    /**
     * Eliminar la categoria de la BD
     */
    public function destroy(Categoria $category)
    {
        $category->delete();
        return redirect()->route('categories.index');
    }
}
