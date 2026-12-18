
@extends('layouts.app')

@section('title', 'Contacto | Viajes Horizonte')

@section('content')

    <section class="contact">
        <h1>Contacta con nosotros</h1>

        <p>Estamos aquí para ayudarte a organizar tu próximo viaje.</p>

        <div class="contact-info">

            <p>
                <strong>Teléfono:</strong>
                <a href="tel:+34910000000">910 000 000</a>
            </p>

            <p>
                <strong>Email:</strong>
                <a href="mailto:info@viajeshorizonte.example">
                    info@viajeshorizonte.example
                </a>
            </p>

            <p>
                <strong>Dirección:</strong>
                Calle Mayor, 10, Madrid
            </p>

        </div>

        <div class="map">
            <img
                src="{{ asset('images/mapa.jpg') }}"
                alt="Mapa de ubicación de Viajes Horizonte"
            >
        </div>

    </section>

@endsection
