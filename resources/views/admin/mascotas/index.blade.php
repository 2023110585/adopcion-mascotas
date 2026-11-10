@extends('layouts.app')
@section('titulo', 'Mascotas')

@section('contenido')
<div class="fila-acciones">
    <h1>Mascotas registradas</h1>
    <a class="btn" href="{{ route('admin.mascotas.create') }}">+ Registrar mascota</a>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>#</th><th>Nombre</th><th>Especie</th><th>Raza</th><th>Edad</th><th>Estado</th></tr></thead>
        <tbody>
        @foreach ($mascotas as $m)
            <tr>
                <td>{{ $m['id'] }}</td><td>{{ $m['nombre'] }}</td><td>{{ $m['especie'] }}</td>
                <td>{{ $m['raza'] }}</td><td>{{ $m['edad'] }}</td><td class="estado">{{ $m['estado'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
