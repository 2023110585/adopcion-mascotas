@extends('layouts.app')
@section('titulo', 'Entrevistas')

@section('contenido')
<div class="fila-acciones">
    <h1>Entrevistas y visitas</h1>
    <a class="btn" href="{{ route('admin.entrevistas.create') }}">+ Programar entrevista</a>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>Adoptante</th><th>Mascota</th><th>Fecha</th><th>Hora</th><th>Tipo</th><th></th></tr></thead>
        <tbody>
        @forelse ($entrevistas as $e)
            <tr>
                <td>{{ $e->solicitud->user->name }}</td>
                <td>{{ $e->solicitud->mascota->nombre }}</td>
                <td>{{ $e->fecha->format('d/m/Y') }}</td>
                <td>{{ $e->hora }}</td>
                <td>{{ $e->tipo }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.entrevistas.destroy', $e) }}" onsubmit="return confirm('¿Cancelar esta entrevista?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-peligro" type="submit">Cancelar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No hay entrevistas programadas.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
