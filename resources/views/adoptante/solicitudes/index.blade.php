@extends('layouts.app')
@section('titulo', 'Mis solicitudes')

@section('contenido')
<div class="fila-acciones">
    <h1>Mis solicitudes</h1>
    <a class="btn" href="{{ route('adoptante.solicitudes.create') }}">+ Nueva solicitud</a>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>N.º</th><th>Mascota</th><th>Fecha</th><th>Estado</th></tr></thead>
        <tbody>
        @foreach ($solicitudes as $s)
            <tr><td>{{ $s['id'] }}</td><td>{{ $s['mascota'] }}</td><td>{{ $s['fecha'] }}</td><td class="estado">{{ $s['estado'] }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
