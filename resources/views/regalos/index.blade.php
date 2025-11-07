<h1>Lista de Regalos</h1>

<a href="{{ route('regalos.create') }}">Crear Nuevo</a>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif

<ul>
@foreach($regalos as $regalo)
<li>
    {{ $regalo->nombre }} - ${{ $regalo->precio }}
    <a href="{{ route('regalos.show', $regalo) }}">Ver</a>
    <a href="{{ route('regalos.edit', $regalo) }}">Editar</a>
    <form action="{{ route('regalos.destroy', $regalo) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Eliminar</button>
    </form>
</li>
@endforeach
</ul>
