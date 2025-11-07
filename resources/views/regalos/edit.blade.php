<h1>Editar Regalo</h1>
@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif
<form action="{{ route('regalos.update', $regalo) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ $regalo->nombre }}" required><br>

    <label>Descripción:</label>
    <input type="text" name="descripcion" value="{{ $regalo->descripcion }}"><br>

    <label>Precio:</label>
    <input type="number" name="precio" step="0.01" value="{{ $regalo->precio }}"><br>

    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('regalos.index') }}">Volver</a>
