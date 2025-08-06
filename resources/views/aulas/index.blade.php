{{-- resources/views/aulas/index.blade.php --}}
@extends('layout')

@section('content')
<h1>Lista de Aulas</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($aulas->count() > 0)
    <ul>
        @foreach($aulas as $aula)
            <li>
                <strong>{{ $aula->nombre }}</strong>
                — 
                <a href="{{ route('aulas.profesores.index', $aula) }}">Ver Profesores</a>
            </li>
        @endforeach
    </ul>
@else
    <p>No hay aulas cargadas.</p>
@endif

<a href="{{ route('aulas.grafico') }}" class="btn btn-primary mt-3">Ver Gráfico</a>

<a href="{{ route('aulas.create') }}" class="btn btn-primary mt-3">Crear Nueva Aula</a>
@endsection
