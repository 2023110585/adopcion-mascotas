@extends('layouts.app')
@section('titulo', 'Acceso denegado')

@section('contenido')
<div class="tarjeta hero">
    <h1>403 · Acceso denegado</h1>
    <p>{{ $exception->getMessage() ?: 'No tienes permiso para ver esta página.' }}</p>
    @auth
        <a class="btn" href="{{ auth()->user()->rutaPanel() }}">Volver a mi panel</a>
    @else
        <a class="btn" href="{{ route('login') }}">Iniciar sesión</a>
    @endauth
</div>
@endsection
