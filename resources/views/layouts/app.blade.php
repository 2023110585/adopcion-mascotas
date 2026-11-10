<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · Adopción de Mascotas</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="cabecera">
        <div class="contenedor">
            @include('layouts.partials.menu')
        </div>
    </header>

    <main>
        <div class="contenedor">
            @include('layouts.partials.alertas')
            @yield('contenido')
        </div>
    </main>

    <footer class="pie">
        Plataforma de Adopción de Mascotas · Lenguaje de Programación III · UDH {{ date('Y') }}
    </footer>
</body>
</html>
