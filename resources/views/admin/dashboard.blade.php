@extends('layouts.app')
@section('titulo', 'Panel del administrador')

@section('contenido')
<h1>Panel del administrador</h1>
<p>Hola, {{ auth()->user()->name }}. Resumen de ejemplo del refugio:</p>
@include('layouts.partials.resumen')
<a class="btn" href="{{ route('admin.mascotas.create') }}">Registrar mascota</a>
<a class="btn btn-sec" href="{{ route('admin.solicitudes.index') }}">Ver solicitudes</a>
@endsection
