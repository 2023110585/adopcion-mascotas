@extends('layouts.app')
@section('titulo', $mascota->nombre)

@section('contenido')
<h1>{{ $mascota->nombre }}</h1>
<div class="tarjeta">
    <table>
        <tbody>
            <tr><th>Especie</th><td>{{ $mascota->especie }}</td></tr>
            <tr><th>Raza</th><td>{{ $mascota->raza }}</td></tr>
            <tr><th>Edad</th><td>{{ $mascota->edad_texto }}</td></tr>
            <tr><th>Sexo</th><td>{{ $mascota->sexo }}</td></tr>
            <tr><th>Tamaño</th><td>{{ $mascota->tamano }}</td></tr>
            <tr><th>Estado</th><td class="estado">{{ $mascota->estado }}</td></tr>
        </tbody>
    </table>
    <h2>Descripción y comportamiento</h2>
    <p>{{ $mascota->descripcion }}</p>

    @if ($yaSolicito)
        <p class="alerta alerta-exito">Ya enviaste una solicitud para esta mascota. Revísala en <a href="{{ route('adoptante.solicitudes.index') }}">Mis solicitudes</a>.</p>
    @elseif ($mascota->estado === 'Disponible')
        <a class="btn btn-acento" href="{{ route('adoptante.solicitudes.create', ['mascota_id' => $mascota->id]) }}">Solicitar adopción</a>
    @endif
    <a class="btn btn-sec" href="{{ route('adoptante.catalogo.index') }}">Volver al catálogo</a>
</div>
@endsection
