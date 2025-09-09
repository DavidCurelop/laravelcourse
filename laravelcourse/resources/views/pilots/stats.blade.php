@extends('layouts.app')

@section('title', $viewData['title'] ?? 'Pilots')
@section('subtitle', $viewData['subtitle'] ?? 'Stats')

@section('content')
  @php
    $counts = $viewData['counts'] ?? ['LA'=>0,'Tokio'=>0];
    $avg    = $viewData['avgNitro'] ?? 0;
  @endphp

  <h2>Estadísticas</h2>
  <ul class="mt-3">
    <li>LA: {{ $counts['LA'] }}</li>
    <li>Tokio: {{ $counts['Tokio'] }}</li>
  </ul>
  <p>Promedio de nivel de nitro: <strong>{{ number_format($avg, 2) }}</strong></p>
@endsection
