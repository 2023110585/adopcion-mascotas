<div class="barra">
    <a class="marca" href="{{ route('welcome') }}">🐾 Adopción de Mascotas</a>

    <nav class="menu">
        @guest
            <a href="{{ route('welcome') }}">Inicio</a>
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Registrarse</a>
        @endguest

        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'activo' : '' }}">Panel</a>
                <a href="{{ route('admin.mascotas.index') }}" class="{{ request()->routeIs('admin.mascotas.*') ? 'activo' : '' }}">Mascotas</a>
                <a href="{{ route('admin.solicitudes.index') }}" class="{{ request()->routeIs('admin.solicitudes.*') ? 'activo' : '' }}">Solicitudes</a>
                <a href="{{ route('admin.entrevistas.index') }}" class="{{ request()->routeIs('admin.entrevistas.*') ? 'activo' : '' }}">Entrevistas</a>
            @elseif (auth()->user()->isAdoptante())
                <a href="{{ route('adoptante.dashboard') }}" class="{{ request()->routeIs('adoptante.dashboard') ? 'activo' : '' }}">Mi panel</a>
                <a href="{{ route('adoptante.catalogo.index') }}" class="{{ request()->routeIs('adoptante.catalogo.*') ? 'activo' : '' }}">Catálogo</a>
                <a href="{{ route('adoptante.solicitudes.index') }}" class="{{ request()->routeIs('adoptante.solicitudes.*') ? 'activo' : '' }}">Mis solicitudes</a>
                <a href="{{ route('adoptante.perfil.edit') }}" class="{{ request()->routeIs('adoptante.perfil.*') ? 'activo' : '' }}">Mi perfil</a>
            @endif

            <span class="rol-badge">{{ auth()->user()->name }} · {{ auth()->user()->role }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @endauth
    </nav>
</div>
