@extends('layouts.app')
@section('title','Registrar piloto')

@section('content')
<h2>Registrar piloto</h2>

<form method="POST" action="{{ route('pilots.store') }}" style="display:grid; gap:.75rem; margin-top:1rem;">
    @csrf
    <label>Nombre
        <input type="text" name="name" value="{{ old('name') }}" required maxlength="120">
    </label>

    <label>Ciudad de origen
        <select name="city" required>
            <option value="">Seleccione…</option>
            <option value="LA" {{ old('city')==='LA'?'selected':'' }}>LA</option>
            <option value="Tokio" {{ old('city')==='Tokio'?'selected':'' }}>Tokio</option>
        </select>
    </label>

    <label>Nivel de nitro
        <input type="number" name="nitro_level" value="{{ old('nitro_level') }}" min="0" required>
    </label>

    @if ($errors->any())
        <ul style="color:#b00020;">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif

    <button type="submit">Guardar</button>
</form>
@endsection
