@extends('layouts.app')
@section('titulo', 'Mis solicitudes')

@section('contenido')
<div class="fila-acciones">
    <h1>Mis solicitudes</h1>
    <a class="btn" href="{{ route('adoptante.solicitudes.create') }}">+ Nueva solicitud</a>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>N.º</th><th>Mascota</th><th>Fecha de envío</th><th>Estado</th></tr></thead>
        <tbody>
        @forelse ($solicitudes as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td><a href="{{ route('adoptante.catalogo.show', $s->mascota) }}">{{ $s->mascota->nombre }}</a></td>
                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                <td class="estado">{{ $s->estado }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Aún no has enviado solicitudes. <a href="{{ route('adoptante.catalogo.index') }}">Explora el catálogo</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
