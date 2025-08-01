@extends('layout')

@section('content')
    <h2>Añadir Profesor al Aula {{ $aula->nombre }}</h2>

    <form action="{{ route('aulas.profesores.store', $aula->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Profesor</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>

    <a href="{{ route('aulas.index') }}" class="btn btn-secondary">Volver al inicio</a>
@endsection
