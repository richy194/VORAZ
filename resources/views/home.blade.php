@extends('layouts.app')

@section('title', 'Inicio - Mi Web')
@section('content')
<section class="hero">
    <div class="container">
        <h1>somos voraz company</h1>
        <p>Desarrollamos los mejores combos de comida gourmet de la mas alta calidad</p>
        <div class="hero-buttons">
            <a href="{{ route('about') }}" class="btn btn-primary">Conócenos</a>
            <a href="{{ route('contact') }}" class="btn btn-secondary">Contáctanos</a>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Nuestras Ventajas</h2>
        <div class="features-grid">
            <div class="feature">
                <i class="fas fa-leaf"></i>
                <h3>100% veganos</h3>
                <p>contamos con carne de lentejas de la mas alta calidad</p>
            </div>
            <div class="feature">
                <i class="fas fa-shipping-fast"></i>
                <h3>eficiencia</h3>
                <p>mantenemos miles de pedidos al dia , la gente si sabe de calidad</p>
            </div>
            <div class="feature">
                <i class="fas fa-fire"></i>
                <h3>autenticidad</h3>
                <p>no hay nada como nuestras hamburguesas al voraz</p>
            </div>
        </div>
    </div>
</section>
@endsection