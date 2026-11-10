@extends('layouts.app')
@section('titulo', 'Solicitudes')

@section('contenido')
<h1>Solicitudes de adopción</h1>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>N.º</th><th>Adoptante</th><th>Mascota</th><th>Fecha</th><th>Estado</th></tr></thead>
        <tbody>
        @foreach ($solicitudes as $s)
            <tr>
                <td>{{ $s['id'] }}</td><td>{{ $s['adoptante'] }}</td><td>{{ $s['mascota'] }}</td>
                <td>{{ $s['fecha'] }}</td><td class="estado">{{ $s['estado'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
