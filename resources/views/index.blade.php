@foreach($productos as $producto)
    <tr>
        <h2>{{ $producto->nombre }}</h2>
        <p>Precio: ${{ $producto->precio }}</p>
        <p>Stock: {{ $producto->stock }} und.</p>
    </tr>
@endforeach 