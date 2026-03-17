@extends('views')
@section('title', 'Detalles del Producto')
@section('content')
    <h1>{{ $producto->nombre }}</h1>
    <p><strong>Precio:</strong> ${{ $producto->precio }}</p>
    <p><strong>Stock:</strong> {{ $producto->stock }} und.</p>
    <p><strong>Descripción:</strong></p>
    <a href="{{ route('productos.edit', $producto) }}">Editar</a>
@endsection