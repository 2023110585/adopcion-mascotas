@extends('layouts.app')
@section('titulo', 'Mascotas')

@section('contenido')
<div class="fila-acciones">
    <h1>Mascotas registradas</h1>
    <a class="btn" href="{{ route('admin.mascotas.create') }}">+ Registrar mascota</a>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>Nombre</th><th>Especie</th><th>Raza</th><th>Edad</th><th>Estado</th><th>Solicitudes</th><th>Acciones</th></tr></thead>
        <tbody>
        @forelse ($mascotas as $m)
            <tr>
                <td>{{ $m->nombre }}</td>
                <td>{{ $m->especie }}</td>
                <td>{{ $m->raza }}</td>
                <td>{{ $m->edad_texto }}</td>
                <td class="estado">{{ $m->estado }}</td>
                <td>{{ $m->solicitudes_count }}</td>
                <td class="acciones">
                    <a class="btn btn-sm btn-sec" href="{{ route('admin.mascotas.edit', $m) }}">Editar</a>
                    <form method="POST" action="{{ route('admin.mascotas.destroy', $m) }}" onsubmit="return confirm('¿Eliminar esta mascota?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-peligro" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">Aún no hay mascotas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
