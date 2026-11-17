@extends('layouts.app')
@section('titulo', 'Editar mascota')

@section('contenido')
<h1>Editar a {{ $mascota->nombre }}</h1>
<div class="tarjeta">
    <form method="POST" action="{{ route('admin.mascotas.update', $mascota) }}">
        @method('PUT')
        @include('admin.mascotas._form')
    </form>
</div>
@endsection
