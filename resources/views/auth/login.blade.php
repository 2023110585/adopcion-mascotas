@extends('layouts.app')
@section('titulo', 'Iniciar sesión')

@section('contenido')
<div class="tarjeta centrado">
    <h1>Iniciar sesión</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="@error('email') campo-error @enderror" required autofocus>
        @error('email') <p class="msg-error">{{ $message }}</p> @enderror

        <label for="password">Contraseña</label>
        <input id="password" type="password" name="password" class="@error('password') campo-error @enderror" required>
        @error('password') <p class="msg-error">{{ $message }}</p> @enderror

        <label><input type="checkbox" name="remember"> Recordarme</label>

        <p><button class="btn" type="submit">Ingresar</button></p>
    </form>
    <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
</div>
@endsection
