@extends('layout')

@section('contenido')
    <h2>Crear Artículo</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('articulos.store') }}" method="POST">
        @include('articulos.form')
    </form>
@endsection
