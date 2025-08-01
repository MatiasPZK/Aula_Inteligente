<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use App\Models\Profesor;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    // Mostrar todos los profesores del aula
    public function index(Aula $aula)
    {
        $profesores = $aula->profesores;
        return view('aulas.profesores.index', compact('aula', 'profesores'));
    }

    // Mostrar formulario para crear profesor
    public function create(Aula $aula)
    {
        return view('aulas.profesores.create', compact('aula'));
    }

    // Guardar un nuevo profesor
    public function store(Request $request, Aula $aula)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email',
        ]);

        $aula->profesores()->create($request->only('nombre', 'email'));

        return redirect()->route('aulas.profesores.index', $aula)
                         ->with('success', 'Profesor añadido correctamente');
    }

    // Mostrar formulario para editar profesor
    public function edit(Aula $aula, Profesor $profesor)
    {
        return view('aulas.profesores.edit', compact('aula', 'profesor'));
    }

    // Actualizar profesor
    public function update(Request $request, Aula $aula, Profesor $profesor)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email',
        ]);

        $profesor->update($request->only('nombre', 'email'));

        return redirect()->route('aulas.profesores.index', $aula)
                         ->with('success', 'Profesor actualizado correctamente');
    }

    // Eliminar profesor
    public function destroy(Aula $aula, Profesor $profesor)
    {
        $profesor->delete();

        return redirect()->route('aulas.profesores.index', $aula)
                         ->with('success', 'Profesor eliminado correctamente');
    }

}
