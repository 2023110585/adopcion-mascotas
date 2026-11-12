@extends('layouts.app')
@section('titulo', 'Nueva solicitud')

@section('contenido')
<h1>Solicitud de adopción</h1>
<div class="tarjeta">
    <form method="POST" action="{{ route('adoptante.solicitudes.store') }}">
        @csrf
        <label for="mascota_id">Mascota</label>
        <select id="mascota_id" name="mascota_id" class="@error('mascota_id') campo-error @enderror">
            <option value="">-- Seleccione --</option>
            @foreach ($mascotas as $m)
                <option value="{{ $m->id }}" @selected((string) old('mascota_id', $mascotaId) === (string) $m->id)>{{ $m->nombre }} ({{ $m->especie }})</option>
            @endforeach
        </select>
        @error('mascota_id') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="telefono">Teléfono (9 dígitos)</label>
        <input id="telefono" name="telefono" value="{{ old('telefono', auth()->user()->telefono) }}" class="@error('telefono') campo-error @enderror">
        @error('telefono') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="direccion">Dirección</label>
        <input id="direccion" name="direccion" value="{{ old('direccion', auth()->user()->direccion) }}" class="@error('direccion') campo-error @enderror">
        @error('direccion') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="vivienda">Tipo de vivienda</label>
        <select id="vivienda" name="vivienda" class="@error('vivienda') campo-error @enderror">
            <option value="">-- Seleccione --</option>
            @foreach (['Casa', 'Departamento'] as $op)
                <option value="{{ $op }}" @selected(old('vivienda') === $op)>{{ $op }}</option>
            @endforeach
        </select>
        @error('vivienda') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="experiencia">¿Ha tenido mascotas antes?</label>
        <select id="experiencia" name="experiencia" class="@error('experiencia') campo-error @enderror">
            <option value="">-- Seleccione --</option>
            @foreach (['Sí', 'No'] as $op)
                <option value="{{ $op }}" @selected(old('experiencia') === $op)>{{ $op }}</option>
            @endforeach
        </select>
        @error('experiencia') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="motivo">¿Por qué quieres adoptar? (mín. 20 caracteres)</label>
        <textarea id="motivo" name="motivo" rows="4" class="@error('motivo') campo-error @enderror">{{ old('motivo') }}</textarea>
        @error('motivo') <p class="msg-error">{{ $message }}</p> @enderror

        <label><input type="checkbox" name="acepta" value="1" @checked(old('acepta'))> Acepto las condiciones de adopción responsable</label>
        @error('acepta') <p class="msg-error">{{ $message }}</p> @enderror

        <p>
            <button class="btn" type="submit">Enviar solicitud</button>
            <a class="btn btn-sec" href="{{ route('adoptante.solicitudes.index') }}">Cancelar</a>
        </p>
    </form>
</div>
@endsection
