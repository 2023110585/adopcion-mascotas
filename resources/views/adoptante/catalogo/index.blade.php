@extends('layouts.app')
@section('titulo', 'Catálogo')

@section('contenido')
<h1>Catálogo de mascotas</h1>
<div class="tarjeta">
    <form method="GET" action="{{ route('adoptante.catalogo.index') }}">
        <label for="especie">Filtrar por especie</label>
        <select id="especie" name="especie">
            <option value="">Todas</option>
            @foreach (['Perro', 'Gato'] as $op)
                <option value="{{ $op }}" @selected($especie === $op)>{{ $op }}</option>
            @endforeach
        </select>
        <p><button class="btn" type="submit">Filtrar</button></p>
    </form>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>Nombre</th><th>Especie</th><th>Raza</th><th>Edad</th><th>Estado</th></tr></thead>
        <tbody>
        @forelse ($mascotas as $m)
            <tr>
                <td>{{ $m['nombre'] }}</td><td>{{ $m['especie'] }}</td><td>{{ $m['raza'] }}</td>
                <td>{{ $m['edad'] }}</td><td class="estado">{{ $m['estado'] }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No hay mascotas con ese filtro.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
