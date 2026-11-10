@extends('layouts.app')
@section('titulo', 'Programar entrevista')

@section('contenido')
<h1>Programar entrevista</h1>
<div class="tarjeta">
    <form method="POST" action="{{ route('admin.entrevistas.store') }}">
        @csrf
        <label for="solicitud">Solicitud (N.º o adoptante)</label>
        <input id="solicitud" name="solicitud" value="{{ old('solicitud') }}" class="@error('solicitud') campo-error @enderror">
        @error('solicitud') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="fecha">Fecha</label>
        <input id="fecha" type="date" name="fecha" value="{{ old('fecha') }}" class="@error('fecha') campo-error @enderror">
        @error('fecha') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="hora">Hora</label>
        <input id="hora" type="time" name="hora" value="{{ old('hora') }}" class="@error('hora') campo-error @enderror">
        @error('hora') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" class="@error('tipo') campo-error @enderror">
            <option value="">-- Seleccione --</option>
            @foreach (['Entrevista virtual', 'Visita al refugio', 'Visita al hogar'] as $op)
                <option value="{{ $op }}" @selected(old('tipo') === $op)>{{ $op }}</option>
            @endforeach
        </select>
        @error('tipo') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
        @error('observaciones') <p class="msg-error">{{ $message }}</p> @enderror

        <p>
            <button class="btn" type="submit">Programar</button>
            <a class="btn btn-sec" href="{{ route('admin.entrevistas.index') }}">Cancelar</a>
        </p>
    </form>
</div>
@endsection
