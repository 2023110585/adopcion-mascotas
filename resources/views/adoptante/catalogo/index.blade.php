@extends('layouts.app')
@section('titulo', 'Catálogo')

@section('contenido')
<h1>Catálogo de mascotas</h1>
<div class="tarjeta">
    <form method="GET" action="{{ route('adoptante.catalogo.index') }}">
        <div class="rejilla">
            <div>
                <label for="especie">Especie</label>
                <select id="especie" name="especie">
                    <option value="">Todas</option>
                    @foreach (['Perro', 'Gato', 'Otro'] as $op)
                        <option value="{{ $op }}" @selected($especie === $op)>{{ $op }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="buscar">Nombre o raza</label>
                <input id="buscar" name="buscar" value="{{ $buscar }}" placeholder="Ej. Labrador">
            </div>
        </div>
        <p>
            <button class="btn" type="submit">Filtrar</button>
            <a class="btn btn-sec" href="{{ route('adoptante.catalogo.index') }}">Limpiar</a>
        </p>
    </form>
</div>

<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>Nombre</th><th>Especie</th><th>Raza</th><th>Edad</th><th>Tamaño</th><th></th></tr></thead>
        <tbody>
        @forelse ($mascotas as $m)
            <tr>
                <td>{{ $m->nombre }}</td>
                <td>{{ $m->especie }}</td>
                <td>{{ $m->raza }}</td>
                <td>{{ $m->edad_texto }}</td>
                <td>{{ $m->tamano }}</td>
                <td><a class="btn" href="{{ route('adoptante.catalogo.show', $m) }}">Ver detalles</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No hay mascotas disponibles con ese filtro.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
