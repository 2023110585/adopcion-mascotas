@if (session('exito'))
    <div class="alerta alerta-exito" role="status">{{ session('exito') }}</div>
@endif

@if ($errors->any())
    <div class="alerta alerta-error" role="alert">
        <strong>Revisa los siguientes errores:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
