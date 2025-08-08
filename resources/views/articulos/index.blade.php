@extends('layout')

@section('contenido')
<div class="container">
    <h1>Listado de Artículos</h1>

    <form method="GET" action="{{ route('articulos.index') }}" class="row mb-4">
        <div class="col-md-3">
            <select name="categoria_id" class="form-select">
                <option value="">-- Categoría --</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->categoria }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="orden_precio" class="form-select">
                <option value="">-- Ordenar por precio --</option>
                <option value="asc" {{ request('orden_precio') == 'asc' ? 'selected' : '' }}>Menor a mayor</option>
                <option value="desc" {{ request('orden_precio') == 'desc' ? 'selected' : '' }}>Mayor a menor</option>
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary" type="submit">Filtrar</button>
            <a href="{{ route('articulos.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <a href="{{ route('articulos.create') }}" class="btn btn-success mb-3">Crear nuevo artículo</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Precio</th>
                <th>descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articulos as $articulo)
                <tr>
                    <td>{{ $articulo->titulo }}</td>
                    <td>{{ $articulo->categoria->categoria }}</td>
                    <td>{{ $articulo->estado->estado }}</td>
                    <td>${{ number_format($articulo->precio, 2) }}</td>
                    <td>{{ Str::limit($articulo->descripcion, 50) }}</td>
                    <td>
                        <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No se encontraron artículos.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
