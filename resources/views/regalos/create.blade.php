<h1>Crear Regalo</h1>
@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif
<form action="{{ route('regalos.store') }}" method="POST">
    @csrf
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br>

    <label>Descripción:</label>
    <input type="text" name="descripcion"><br>

    <label>Precio:</label>
    <input type="number" name="precio" step="0.01"><br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('regalos.index') }}">Volver</a>
