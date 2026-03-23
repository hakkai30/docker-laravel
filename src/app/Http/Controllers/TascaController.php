<?php

namespace App\Http\Controllers;

use App\Models\Tasca;
use App\Models\Categoria; // <-- ¡ESTA LÍNEA ES VITAL!
use Illuminate\Http\Request;

class TascaController extends Controller
{
    public function index()
    {
        // Cargamos las tareas con su categoría para que no dé error
        $tasques = Tasca::with('categoria')->get();
        return view('tasques.index', compact('tasques'));
    }

    public function create()
    {
        // Necesitamos todas las categorías para el desplegable
        $categories = Categoria::all();
        return view('tasques.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:150',
        ]);

        // Guardamos todo (incluyendo el categoria_id)
        Tasca::create($request->all());

        return redirect()->route('tasques.index');
    }

    public function edit(Tasca $tasca)
    {
        $categories = Categoria::all();
        return view('tasques.edit', compact('tasca', 'categories'));
    }

    public function update(Request $request, Tasca $tasca)
    {
        $request->validate([
            'title' => 'required|max:150',
        ]);

        $tasca->update($request->all());

        return redirect()->route('tasques.index');
    }

    public function destroy(Tasca $tasca)
    {
        $tasca->delete();
        return redirect()->route('tasques.index');
    }
}
