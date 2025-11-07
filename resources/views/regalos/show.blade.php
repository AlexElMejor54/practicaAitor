<h1>{{ $regalo->nombre }}</h1>

<p>Descripción: {{ $regalo->descripcion }}</p>
<p>Precio: ${{ $regalo->precio }}</p>

<a href="{{ route('regalos.index') }}">Volver</a>
