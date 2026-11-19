@extends('layouts.app')
@section('titulo', 'Solicitud #'.$solicitud->id)

@section('contenido')
<h1>Solicitud #{{ $solicitud->id }} · <span class="estado">{{ $solicitud->estado }}</span></h1>
<div class="rejilla">
    <div class="tarjeta">
        <h2>Adoptante</h2>
        <dl class="detalle">
            <dt>Nombre</dt><dd>{{ $solicitud->user->name }}</dd>
            <dt>Correo</dt><dd>{{ $solicitud->user->email }}</dd>
            <dt>Teléfono</dt><dd>{{ $solicitud->telefono }}</dd>
            <dt>Dirección</dt><dd>{{ $solicitud->direccion }}</dd>
            <dt>Vivienda</dt><dd>{{ $solicitud->vivienda }}</dd>
            <dt>Ha tenido mascotas</dt><dd>{{ $solicitud->experiencia }}</dd>
        </dl>
    </div>
    <div class="tarjeta">
        <h2>Mascota</h2>
        <dl class="detalle">
            <dt>Nombre</dt><dd>{{ $solicitud->mascota->nombre }}</dd>
            <dt>Especie y raza</dt><dd>{{ $solicitud->mascota->especie }} · {{ $solicitud->mascota->raza }}</dd>
            <dt>Estado de la mascota</dt><dd>{{ $solicitud->mascota->estado }}</dd>
        </dl>
    </div>
</div>
<div class="tarjeta">
    <h2>Motivo de adopción</h2>
    <p>{{ $solicitud->motivo }}</p>

    @if ($solicitud->estado === 'Pendiente')
        <div class="acciones">
            <form method="POST" action="{{ route('admin.solicitudes.aceptar', $solicitud) }}">
                @csrf
                @method('PATCH')
                <button class="btn" type="submit">Aceptar solicitud</button>
            </form>
            <form method="POST" action="{{ route('admin.solicitudes.rechazar', $solicitud) }}" onsubmit="return confirm('¿Rechazar esta solicitud?')">
                @csrf
                @method('PATCH')
                <button class="btn btn-peligro" type="submit">Rechazar</button>
            </form>
        </div>
    @elseif ($solicitud->estado === 'Aceptada' && ! $solicitud->entrevista)
        <a class="btn btn-acento" href="{{ route('admin.entrevistas.create', ['solicitud_id' => $solicitud->id]) }}">Programar entrevista</a>
    @elseif ($solicitud->entrevista)
        <p class="alerta alerta-exito">Entrevista: {{ $solicitud->entrevista->fecha->format('d/m/Y') }} a las {{ $solicitud->entrevista->hora }} ({{ $solicitud->entrevista->tipo }}).</p>
    @endif
    <p><a href="{{ route('admin.solicitudes.index') }}">← Volver a solicitudes</a></p>
</div>
@endsection
