@extends('layouts.app')
@section('titulo', 'Registrar mascota')

@section('contenido')
<h1>Registrar mascota</h1>
<div class="tarjeta">
    <form method="POST" action="{{ route('admin.mascotas.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" value="{{ old('nombre') }}" class="@error('nombre') campo-error @enderror">
        @error('nombre') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="especie">Especie</label>
        <select id="especie" name="especie" class="@error('especie') campo-error @enderror">
            <option value="">-- Seleccione --</option>
            @foreach (['Perro', 'Gato', 'Otro'] as $op)
                <option value="{{ $op }}" @selected(old('especie') === $op)>{{ $op }}</option>
            @endforeach
        </select>
        @error('especie') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="raza">Raza</label>
        <input id="raza" name="raza" value="{{ old('raza') }}" class="@error('raza') campo-error @enderror">
        @error('raza') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="edad_meses">Edad (meses)</label>
        <input id="edad_meses" type="number" name="edad_meses" value="{{ old('edad_meses') }}" class="@error('edad_meses') campo-error @enderror">
        @error('edad_meses') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="sexo">Sexo</label>
        <select id="sexo" name="sexo" class="@error('sexo') campo-error @enderror">
            <option value="">-- Seleccione --</option>
            @foreach (['Macho', 'Hembra'] as $op)
                <option value="{{ $op }}" @selected(old('sexo') === $op)>{{ $op }}</option>
            @endforeach
        </select>
        @error('sexo') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="estado">Estado</label>
        <select id="estado" name="estado" class="@error('estado') campo-error @enderror">
            <option value="">-- Seleccione --</option>
            @foreach (['Disponible', 'En proceso', 'Adoptada'] as $op)
                <option value="{{ $op }}" @selected(old('estado') === $op)>{{ $op }}</option>
            @endforeach
        </select>
        @error('estado') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="descripcion">Descripción y comportamiento</label>
        <textarea id="descripcion" name="descripcion" rows="4" class="@error('descripcion') campo-error @enderror">{{ old('descripcion') }}</textarea>
        @error('descripcion') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="foto">Fotografía (opcional)</label>
        <input id="foto" type="file" name="foto" accept="image/*">
        @error('foto') <p class="msg-error">{{ $message }}</p> @enderror

        <p>
            <button class="btn" type="submit">Guardar</button>
            <a class="btn btn-sec" href="{{ route('admin.mascotas.index') }}">Cancelar</a>
        </p>
    </form>
</div>
@endsection
