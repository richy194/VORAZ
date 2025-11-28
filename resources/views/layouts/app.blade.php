<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Voraz - Hamburguesas Veganas')</title>
    
    <!-- CSS CORREGIDO -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="{{ route('home') }}" class="logo-link">
                        <i class="fas fa-hamburger"></i>
                        <span>VORAZ</span>
                    </a>
                </div>

                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <i class="fas fa-home"></i> HOME
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('catalogo') }}" class="nav-link {{ request()->routeIs('catalogo') ? 'active' : '' }}">
                            <i class="fas fa-utensils"></i> CATÁLOGO
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <i class="fas fa-users"></i> ABOUT US
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">
                            <i class="fas fa-concierge-bell"></i> SERVICE
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                            <i class="fas fa-envelope"></i> CONTACT
                        </a>
                    </li>
                </ul>

                <div class="nav-toggle">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Contenido principal -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-hamburger"></i> VORAZ</h3>
                    <p>Desarrollamos los mejores combos voraz con ingredientes 100% veganos y de la más alta calidad.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="{{ route('catalogo') }}"><i class="fas fa-utensils"></i> Catálogo</a></li>
                        <li><a href="{{ route('about') }}"><i class="fas fa-users"></i> About Us</a></li>
                        <li><a href="{{ route('services') }}"><i class="fas fa-concierge-bell"></i> Service</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-envelope"></i> Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Horario de Atención</h4>
                    <p><i class="fas fa-clock"></i> Lunes a Domingo</p>
                    <p>11:00 AM - 10:00 PM</p>
                    <div class="horario-info">
                        <p><i class="fas fa-motorcycle"></i> Delivery Disponible</p>
                        <p><i class="fas fa-store"></i> Take Away</p>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Contacto</h4>
                    <p><i class="fas fa-envelope"></i> info@voraz.com</p>
                    <p><i class="fas fa-phone"></i> +57 302 552 4176</p>
                    <p><i class="fas fa-map-marker-alt"></i> Medellín, Colombia</p>
                    <p><i class="fab fa-whatsapp"></i> WhatsApp: +57 302 552 4176</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Voraz Hamburguesas Veganas. Todos los derechos reservados.</p>
                <p class="footer-credits">Hecho con <i class="fas fa-heart" style="color: #ef4444;"></i> para amantes de la buena comida vegana</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript CORREGIDO -->
    <script src="{{ asset('js/script.js') }}"></script>
    
    <!-- Mensajes -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
            <button class="alert-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
            <button class="alert-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Por favor corrige los siguientes errores:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button class="alert-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif
</body>
</html>