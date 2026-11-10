@extends('layouts.app')
@section('titulo', 'Mi panel')

@section('contenido')
<h1>Mi panel</h1>
<p>Hola, {{ auth()->user()->name }}. Este es tu resumen de ejemplo:</p>
@include('layouts.partials.resumen')
<a class="btn" href="{{ route('adoptante.catalogo.index') }}">Ver catálogo</a>
<a class="btn btn-acento" href="{{ route('adoptante.solicitudes.create') }}">Nueva solicitud</a>
@endsection
