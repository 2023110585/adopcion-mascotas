@extends('layouts.app')
@section('titulo', 'Registro')

@section('contenido')
<div class="tarjeta centrado">
    <h1>Crear cuenta de adoptante</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nombre completo</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" class="@error('name') campo-error @enderror" required>
        @error('name') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="@error('email') campo-error @enderror" required>
        @error('email') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="password">Contraseña (mínimo 8 caracteres)</label>
        <input id="password" type="password" name="password" class="@error('password') campo-error @enderror" required>
        @error('password') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="password_confirmation">Confirmar contraseña</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <p><button class="btn" type="submit">Registrarme</button></p>
    </form>
    <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
</div>
@endsection
