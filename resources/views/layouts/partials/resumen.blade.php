<div class="rejilla">
    @foreach ($resumen as $item)
        <div class="tarjeta">
            <div class="cifra">{{ $item['valor'] }}</div>
            <div>{{ $item['titulo'] }}</div>
        </div>
    @endforeach
</div>
