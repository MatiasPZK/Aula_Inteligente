@extends('layout')

@section('content')
<h2>Profesores del Aula {{ $aula->id }}</h2>

<a href="{{ route('aulas.profesores.create', $aula) }}" class="btn btn-success mb-3">Añadir Profesor</a>

<table class="table">
  <thead>
    <tr>
      <th>Nombre</th>
      <th>Email</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($profesores as $profesor)
    <tr>
      <td>{{ $profesor->nombre }}</td>
      <td>{{ $profesor->email }}</td>
      <td>
        <a href="{{ route('aulas.profesores.edit', [$aula, $profesor]) }}" class="btn btn-sm btn-warning">Editar</a>
        <form action="{{ route('aulas.profesores.destroy', [$aula, $profesor]) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar profesor?')">Eliminar</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<a href="{{ route('aulas.index') }}" class="btn btn-secondary">Volver al inicio</a>
@endsection
