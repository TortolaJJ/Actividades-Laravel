@extends('layouts.app')

@section('title', 'Servicios | Viajes Horizonte')

@section('content')

    <section class="services">
        <h1>Nuestros destinos</h1>

        <p>Descubre algunos de los viajes que hemos preparado para ti.</p>

                <div class="cards-container">

            <x-card
                city="París"
                image="paris.jpg"
                price="650 €"
                days="5"
                description="Disfruta de la ciudad del amor y visita sus monumentos más emblemáticos."
                link="https://es.wikipedia.org/wiki/Par%C3%ADs"
            />

            <x-card
                city="Roma"
                image="roma.jpg"
                price="550 €"
                days="4"
                description="Descubre la historia, el arte y la gastronomía de la capital italiana."
                link="https://es.wikipedia.org/wiki/Roma"
            />

            <x-card
                city="Londres"
                image="londres.jpg"
                price="700 €"
                days="6"
                description="Explora sus monumentos, museos y sus famosos barrios."
                link="https://es.wikipedia.org/wiki/Londres"
            />

        </div>

    </section>

@endsection