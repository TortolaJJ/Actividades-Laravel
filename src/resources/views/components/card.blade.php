@props(['city', 'image', 'price', 'days', 'description', 'link'])

<article class="card">

    <img
        src="{{ asset('images/' . $image) }}"
        alt="Paisaje de {{ $city }}"
    >

    <h3>{{ $city }}</h3>

    <p><strong>Precio:</strong> {{ $price }}</p>

    <p><strong>Duración:</strong> {{ $days }} días</p>

    <p>{{ $description }}</p>

    <a href="{{ $link }}">Descubrir destino</a>

</article>