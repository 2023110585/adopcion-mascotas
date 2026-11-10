@extends('layouts.app')
@section('titulo', 'Bienvenida')

@section('contenido')
<section class="tarjeta hero">
    <h1>Encuentra a tu nuevo mejor amigo</h1>
    <p>Conectamos refugios de animales con personas que quieren adoptar.</p>

    @guest
        <p>Regístrate para conocer a las mascotas y enviar tu solicitud de adopción.</p>
        <a class="btn" href="{{ route('register') }}">Crear cuenta</a>
        <a class="btn btn-sec" href="{{ route('login') }}">Iniciar sesión</a>
    @endguest

    @auth
        <p>Hola, <strong>{{ auth()->user()->name }}</strong>. Ya iniciaste sesión como <em>{{ auth()->user()->role }}</em>.</p>
        <a class="btn btn-acento" href="{{ route('dashboard') }}">Ir a mi panel</a>
    @endauth
</section>
@endsection
