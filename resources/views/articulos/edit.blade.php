@extends('layout')

@section('contenido')
    <h2>Editar Artículo</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('articulos.update', $articulo) }}" method="POST">
        @method('PUT')
        @include('articulos.form')
    </form>
@endsection
