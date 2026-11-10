@extends('layouts.app')
@section('titulo', 'Entrevistas')

@section('contenido')
<div class="fila-acciones">
    <h1>Entrevistas y visitas</h1>
    <a class="btn" href="{{ route('admin.entrevistas.create') }}">+ Programar entrevista</a>
</div>
<div class="tarjeta tabla-wrap">
    <table>
        <thead><tr><th>#</th><th>Adoptante</th><th>Mascota</th><th>Fecha</th><th>Hora</th><th>Tipo</th></tr></thead>
        <tbody>
        @foreach ($entrevistas as $e)
            <tr>
                <td>{{ $e['id'] }}</td><td>{{ $e['adoptante'] }}</td><td>{{ $e['mascota'] }}</td>
                <td>{{ $e['fecha'] }}</td><td>{{ $e['hora'] }}</td><td>{{ $e['tipo'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
