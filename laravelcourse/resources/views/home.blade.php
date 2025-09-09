@extends('layouts.app')
@section('title','Inicio')

@section('content')
<h1>Gestión de Pilotos</h1>
<nav style="display:grid; gap:.5rem; margin-top:1rem;">
    <a href="{{ route('pilots.create') }}">Registrar pilotos</a>
    <a href="{{ route('pilots.index') }}">Listar pilotos</a>
    <a href="{{ route('pilots.stats') }}">Estadísticas de pilotos</a>
</nav>
@endsection
