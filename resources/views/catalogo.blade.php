@extends('layouts.app')

@section('title', 'Catálogo - Hamburguesas Veganas Voraz')
@section('description', 'Descubre nuestra deliciosa variedad de hamburguesas veganas 100% naturales')

@section('content')
<!-- Hero Section Ultra Mejorada -->
<section class="hero-catalogo">
    <div class="hero-background">
        <div class="hero-overlay"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i>
                <span>Más de 1,000 clientes satisfechos</span>
            </div>
            <h1 class="hero-title">Sabor que <span class="highlight">Transforma</span></h1>
            <p class="hero-subtitle">Cada hamburguesa es una obra maestra vegana creada con ingredientes premium y mucho amor. Descubre por qué somos la elección #1 en Medellín.</p>
            
            <div class="hero-features">
                <div class="feature-pill">
                    <i class="fas fa-seedling"></i>
                    <span>Ingredientes Orgánicos</span>
                </div>
                <div class="feature-pill">
                    <i class="fas fa-clock"></i>
                    <span>Preparación en 12min</span>
                </div>
                <div class="feature-pill">
                    <i class="fas fa-truck"></i>
                    <span>Envío Express Gratis</span>
                </div>
                <div class="feature-pill">
                    <i class="fas fa-heart"></i>
                    <span>100% Plant-Based</span>
                </div>
            </div>

            <div class="hero-actions">
                <a href="#catalogo" class="btn btn-hero-primary">
                    <i class="fas fa-utensils"></i> Explorar Catálogo
                </a>
                <a href="https://wa.me/573025524176" class="btn btn-hero-whatsapp">
                    <i class="fab fa-whatsapp"></i> Pedir por WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Catálogo Section Ultra Mejorada -->
<section id="catalogo" class="catalogo-section">
    <div class="container">
        <!-- Header del Catálogo Mejorado -->
        <div class="catalogo-header">
            <div class="header-content">
                <h2 class="section-title">Nuestras <span class="accent">Creaciones</span></h2>
                <p class="section-subtitle">Cada hamburguesa cuenta una historia de sabor, textura y pasión por lo natural</p>
            </div>
            <div class="header-stats">
                <div class="stat-item">
                    <div class="stat-number">{{ count($hamburguesas) }}+</div>
                    <div class="stat-label">Especialidades</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4.9★</div>
                    <div class="stat-label">Rating Promedio</div>
                </div>
            </div>
        </div>

        <!-- Filtros Avanzados -->
        <div class="filtros-avanzados">
            <div class="filtros-group">
                <div class="filtro-category">
                    <button class="filtro-btn active" data-filtro="todas">
                        <div class="filtro-icon">
                            <i class="fas fa-border-all"></i>
                        </div>
                        <span>Todas</span>
                    </button>
                    <button class="filtro-btn" data-filtro="destacadas">
                        <div class="filtro-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <span>Top Ventas</span>
                    </button>
                    <button class="filtro-btn" data-filtro="economicas">
                        <div class="filtro-icon">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <span>Económicas</span>
                    </button>
                    <button class="filtro-btn" data-filtro="premium">
                        <div class="filtro-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <span>Premium</span>
                    </button>
                    <button class="filtro-btn" data-filtro="nuevas">
                        <div class="filtro-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <span>Nuevas</span>
                    </button>
                </div>
            </div>
            
            <div class="filtros-extra">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Buscar hamburguesa..." class="search-input">
                </div>
                <div class="sort-select">
                    <select class="sort-options">
                        <option value="popular">Más Populares</option>
                        <option value="price-asc">Precio: Menor a Mayor</option>
                        <option value="price-desc">Precio: Mayor a Menor</option>
                        <option value="name">Orden Alfabético</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Grid de Hamburguesas Ultra Mejorado -->
        <div class="hamburguesas-grid-modern">
            @foreach($hamburguesas as $index => $hamburguesa)
            <div class="hamburguesa-card-modern" 
                 data-categoria="{{ $hamburguesa['destacada'] ? 'destacadas' : 'normal' }} 
                                {{ $hamburguesa['precio'] < 11 ? 'economicas' : '' }} 
                                {{ $hamburguesa['precio'] > 12 ? 'premium' : '' }}
                                {{ $index < 2 ? 'nuevas' : '' }}">
                
                <!-- Badges Mejorados -->
                <div class="card-badges-modern">
                    @if($hamburguesa['destacada'])
                    <div class="badge-modern badge-top">
                        <i class="fas fa-fire"></i>
                        <span>Más Pedida</span>
                    </div>
                    @endif
                    @if($hamburguesa['precio'] < 10)
                    <div class="badge-modern badge-offer">
                        <i class="fas fa-bolt"></i>
                        <span>-20%</span>
                    </div>
                    @endif
                    @if($hamburguesa['precio'] > 12)
                    <div class="badge-modern badge-premium">
                        <i class="fas fa-award"></i>
                        <span>Gourmet</span>
                    </div>
                    @endif
                    @if($index < 2)
                    <div class="badge-modern badge-new">
                        <i class="fas fa-star"></i>
                        <span>Nueva</span>
                    </div>
                    @endif
                </div>
                
                <!-- Imagen con Efectos -->
                <div class="hamburguesa-imagen-modern">
                    <div class="image-container">
                        <img src="{{ asset('images/hamburguesas/' . $hamburguesa['imagen']) }}" 
                             alt="{{ $hamburguesa['nombre'] }}" 
                             class="product-image"
                             onerror="this.src='https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?w=400&h=300&fit=crop'">
                        <div class="image-gradient"></div>
                    </div>
                    <div class="quick-actions">
                        <button class="action-btn btn-favorite" title="Agregar a favoritos">
                            <i class="far fa-heart"></i>
                        </button>
                        <button class="action-btn btn-quick-view" title="Vista rápida">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Información Mejorada -->
                <div class="hamburguesa-info-modern">
                    <div class="product-header">
                        <h3 class="product-title">{{ $hamburguesa['nombre'] }}</h3>
                        <div class="product-meta">
                            <div class="rating-modern">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="rating-value">4.8</span>
                                <span class="rating-count">(128)</span>
                            </div>
                        </div>
                    </div>
                    
                    <p class="product-description">{{ $hamburguesa['descripcion'] }}</p>
                    
                    <div class="nutrition-info">
                        <div class="nutrition-item">
                            <i class="fas fa-fire"></i>
                            <span>≈ 450 cal</span>
                        </div>
                        <div class="nutrition-item">
                            <i class="fas fa-clock"></i>
                            <span>12-15 min</span>
                        </div>
                    </div>
                    
                    <div class="ingredients-preview">
                        <div class="ingredients-scroll">
                            @foreach($hamburguesa['ingredientes'] as $ingrediente)
                            <span class="ingredient-chip">
                                {{ $ingrediente }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="product-footer">
                        <div class="price-section">
                            <div class="current-price">${{ number_format($hamburguesa['precio'], 2) }}</div>
                            @if($hamburguesa['precio'] < 10)
                            <div class="original-price">${{ number_format($hamburguesa['precio'] + 2, 2) }}</div>
                            @endif
                        </div>
                        <div class="action-buttons">
                            <button class="btn-cart-add" data-hamburguesa="{{ $hamburguesa['nombre'] }}">
                                <i class="fas fa-plus"></i>
                                <span>Agregar</span>
                            </button>
                            <button class="btn-quick-order" data-hamburguesa="{{ $hamburguesa['nombre'] }}">
                                <i class="fas fa-bolt"></i>
                                <span>Ordenar</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Load More Button -->
        <div class="load-more-section">
            <button class="btn-load-more">
                <i class="fas fa-spinner"></i>
                Cargar Más Hamburguesas
            </button>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section-catalogo">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h4>100% Ingredientes Naturales</h4>
                <p>Seleccionamos los mejores productos orgánicos para tu salud</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>Preparación Express</h4>
                <p>Tu hamburguesa lista en máximo 15 minutos</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h4>Delivery Gratis</h4>
                <p>Envio sin costo en órdenes mayores a $20.000</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <h4>Empaque Eco-Friendly</h4>
                <p>Comprometidos con el medio ambiente</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section Ultra Mejorado -->
<section class="cta-ultimate">
    <div class="cta-background">
        <div class="cta-overlay"></div>
    </div>
    <div class="container">
        <div class="cta-content-ultimate">
            <div class="cta-text">
                <h2>¿Listo para una experiencia <span class="highlight">Voraz</span>?</h2>
                <p>Únete a más de 1,000 clientes satisfechos que han descubierto el verdadero sabor de la comida vegana</p>
                
                <div class="cta-stats">
                    <div class="cta-stat">
                        <div class="stat-number">1,000+</div>
                        <div class="stat-label">Clientes Felices</div>
                    </div>
                    <div class="cta-stat">
                        <div class="stat-number">4.9★</div>
                        <div class="stat-label">Rating en Google</div>
                    </div>
                    <div class="cta-stat">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Recomiendan</div>
                    </div>
                </div>
            </div>
            
            <div class="cta-actions-ultimate">
                <a href="https://wa.me/573025524176" class="btn-cta-whatsapp-ultimate">
                    <i class="fab fa-whatsapp"></i>
                    <div class="btn-content">
                        <span class="btn-title">Ordenar por WhatsApp</span>
                        <span class="btn-subtitle">Respuesta en 2min</span>
                    </div>
                </a>
                
                <a href="{{ route('contact') }}" class="btn-cta-custom">
                    <i class="fas fa-magic"></i>
                    <div class="btn-content">
                        <span class="btn-title">Creación Personalizada</span>
                        <span class="btn-subtitle">Diseña tu hamburguesa</span>
                    </div>
                </a>
                
                <div class="cta-phone">
                    <i class="fas fa-phone"></i>
                    <div class="phone-info">
                        <span class="phone-number">+57 302 552 4176</span>
                        <span class="phone-label">Llamada directa</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection