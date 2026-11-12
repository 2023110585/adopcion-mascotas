@extends('layouts.app')
@section('titulo', 'Mi perfil')

@section('contenido')
<h1>Mi perfil</h1>
<div class="tarjeta">
    <form method="POST" action="{{ route('adoptante.perfil.update') }}">
        @csrf
        @method('PUT')
        <label for="name">Nombre</label>
        <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" class="@error('name') campo-error @enderror">
        @error('name') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="email">Correo (no editable)</label>
        <input id="email" value="{{ auth()->user()->email }}" disabled>

        <label for="telefono">Teléfono (9 dígitos)</label>
        <input id="telefono" name="telefono" value="{{ old('telefono', auth()->user()->telefono) }}" class="@error('telefono') campo-error @enderror">
        @error('telefono') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="direccion">Dirección</label>
        <input id="direccion" name="direccion" value="{{ old('direccion', auth()->user()->direccion) }}" class="@error('direccion') campo-error @enderror">
        @error('direccion') <p class="msg-error">{{ $message }}</p> @enderror

        <p><button class="btn" type="submit">Actualizar</button></p>
    </form>
</div>
@endsection
