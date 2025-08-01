@extends('layout')

@section('content')
<h2>Crear Nueva Aula</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('aulas.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre del Aula</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Crear Aula</button>
    <a href="{{ route('aulas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
