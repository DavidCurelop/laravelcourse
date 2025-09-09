@extends('layouts.app')

@section('title', $viewData['title'] ?? 'Pilots')
@section('subtitle', $viewData['subtitle'] ?? 'List')

@section('content')
  <h2>Lista de pilotos</h2>
  <table class="table table-striped mt-3">
    <thead><tr><th>ID</th><th>Nombre</th><th>Ciudad</th><th>Nitro</th></tr></thead>
    <tbody>
      @forelse(($viewData['pilots'] ?? []) as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td>
            @if($p->city === 'Tokio')
              {{ $p->name }} <small>(Reto Tokio)</small>
            @else
              <span class="text-primary">{{ $p->name }}</span>
            @endif
          </td>
          <td>{{ $p->city }}</td>
          <td>{{ $p->nitro_level }}</td>
        </tr>
      @empty
        <tr><td colspan="4">Sin registros</td></tr>
      @endforelse
    </tbody>
  </table>
@endsection
