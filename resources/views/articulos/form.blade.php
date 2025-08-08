@csrf
<div class="mb-3">
    <label class="form-label">Título</label>
    <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $articulo->titulo ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">descripción</label>
    <textarea name="descripcion" class="form-control" rows="5">{{ old('descripcion', $articulo->descripcion ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Categoría</label>
    <select name="categoria_id" class="form-select">
        @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                {{ (old('categoria_id', $articulo->categoria_id ?? '') == $categoria->id) ? 'selected' : '' }}>
                {{ $categoria->categoria }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">precio</label>
    <input type="text" name="precio" class="form-control" value="{{ old('precio', $articulo->precio ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Estado</label>
    <select name="estado_id" class="form-select">
        @foreach($estados as $estado)
            <option value="{{ $estado->id }}"
                {{ (old('estado_id', $articulo->estado_id ?? '') == $estado->id) ? 'selected' : '' }}>
                {{ $estado->estado }}
            </option>
        @endforeach
    </select>
</div>
<button class="btn btn-primary" type="submit">Guardar</button>
<a href="{{ route('articulos.index') }}" class="btn btn-secondary">Cancelar</a>
