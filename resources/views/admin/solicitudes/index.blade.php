@extends('layouts.app')
@section('titulo', 'Solicitudes')

@section('contenido')
<h1>Solicitudes de adopción</h1>
<div class="tarjeta">
    <form method="GET" action="{{ route('admin.solicitudes.index') }}">
        <label for="estado">Filtrar por estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach (['Pendiente', 'Aceptada', 'Rechazada'] as $op)
                <option value="{{ $op }}" @selected($estado === $op)>{{ $op }}</option>
            @endforeach
        </select>
        <p><button class="btn" type="submit">Filtrar</button></p>
    </form>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>N.º</th><th>Adoptante</th><th>Mascota</th><th>Fecha</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        @forelse ($solicitudes as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->user->name }}</td>
                <td>{{ $s->mascota->nombre }}</td>
                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                <td class="estado">{{ $s->estado }}</td>
                <td><a class="btn btn-sm" href="{{ route('admin.solicitudes.show', $s) }}">Revisar</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No hay solicitudes con ese filtro.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
