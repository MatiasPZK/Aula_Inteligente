<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use Illuminate\Http\Request;

class AulaController extends Controller
{
    /**
     * Mostrar todas las aulas
     */
    public function index()
    {
        $aulas = Aula::all();
        return view('aulas.index', compact('aulas'));
    }

    /**
     * Mostrar el formulario para crear un aula
     */
    public function create()
    {
        return view('aulas.create');
    }

    /**
     * Guardar una nueva aula
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        Aula::create([
            'nombre' => $request->nombre
        ]);

        return redirect()->route('aulas.index')->with('success', 'Aula creada correctamente');
    }

    /**
     * Mostrar una aula en detalle
     */
    public function show(Aula $aula)
    {
        return view('aulas.show', compact('aula'));
    }

    /**
     * Mostrar formulario para editar un aula
     */
    public function edit(Aula $aula)
    {
        return view('aulas.edit', compact('aula'));
    }

    /**
     * Actualizar un aula existente
     */
    public function update(Request $request, Aula $aula)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $aula->update([
            'nombre' => $request->nombre
        ]);

        return redirect()->route('aulas.index')->with('success', 'Aula actualizada correctamente');
    }

    /**
     * Eliminar un aula
     */
    public function destroy(Aula $aula)
    {
        $aula->delete();
        return redirect()->route('aulas.index')->with('success', 'Aula eliminada correctamente');
    }

    public function grafico()
    {
        $aulas = \App\Models\Aula::all();
        return view('aulas.grafico', compact('aulas'));
    }
}
