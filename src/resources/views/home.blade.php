
@extends('layouts.app')

@section('title', 'Inicio | Viajes Horizonte')

@section('content')

    <section class="hero">
        <h1>Viajes Horizonte</h1>

        <p>Descubre el mundo y vive experiencias inolvidables.</p>

        <img
            src="{{ asset('images/portada.jpg') }}"
            alt="Paisaje de un destino turístico"
        >
    </section>

@endsection