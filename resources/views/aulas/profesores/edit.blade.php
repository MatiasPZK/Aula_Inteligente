@extends('layout')

@section('content')
    <h2>Editar Profesor</h2>

    <form action="{{ route('aulas.profesores.update', [$aula, $profesor]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Profesor</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $profesor->nombre) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('aulas.profesores.index', $aula) }}" class="btn btn-secondary">Cancelar</a>

        <a href="{{ route('aulas.index') }}" class="btn btn-secondary">Volver al inicio</a>
    </form>

    
@endsection
