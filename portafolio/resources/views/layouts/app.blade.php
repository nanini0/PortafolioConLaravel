<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Portafolio')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="{{ url('/') }}">Mi Portafolio</a>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">Inicio</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('project.index') }}" class="nav-link">Proyectos</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contact.show') }}" class="nav-link">Contacto</a>
                </li>
            </ul>
        </div>
    </nav>

    
    <main class="main-content">
        @yield('content')
    </main>

    
    <footer class="footer">
        <p>&copy; 2024 Mi Portafolio. Todos los derechos reservados.</p>
    </footer>

    @yield('scripts')
</body>
</html>