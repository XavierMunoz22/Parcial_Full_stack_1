<form action="{{ route('productos.store') }}" method="POST">
    @csrf
    <div>
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required value="{{ old('nombre') }}">
    </div>
    <div>
        <label for="precio">Precio:</label>
        <input type="number" name="precio" step="0.01" required value="{{ old('precio') }}">
    </div>
    <div>
        <label for="stock">Stock:</label>
        <input type="number" name="stock" required value="{{ old('stock') }}">
    </div>
    <button type="submit">Crear Producto</button>

</form>