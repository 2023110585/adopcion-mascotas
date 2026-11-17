@extends('layouts.app')
@section('titulo', 'Registrar mascota')

@section('contenido')
<h1>Registrar mascota</h1>
<div class="tarjeta">
    <form method="POST" action="{{ route('admin.mascotas.store') }}">
        @include('admin.mascotas._form')
    </form>
</div>
@endsection
