@extends('layouts.app')

@section('title', 'Servicios - Mi Web')
@section('content')
<section class="hero">
    <div class="container">
        <h1>Nuestros Servicios</h1>
        <p>Conoce todo lo que podemos hacer por ti</p>
    </div>
</section>

<section class="services-content">
    <div class="container">
        <div class="service">
            <h2>Desarrollo Web</h2>
            <p>Creación de sitios web modernos y responsivos.</p>
        </div>
        <div class="service">
            <h2>Diseño UI/UX</h2>
            <p>Diseños centrados en la experiencia del usuario.</p>
        </div>
        <div class="service">
            <h2>Consultoría</h2>
            <p>Asesoramiento profesional para tu proyecto web.</p>
        </div>
    </div>
</section>
@endsection