<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use App\Models\Articulo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{

    public function index(Request $request)
    {
        $categorias = Categoria::all();
        $estados = Estado::all();
        $query = Articulo::query()->with('categoria', 'estado');

        // Filtro por categoría
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        // Orden por precio
        if ($request->filled('orden_precio')) {
            $query->orderBy('precio', $request->orden_precio);
        }

        $articulos = $query->get();

        return view('articulos.index', compact('articulos', 'categorias', 'estados'));
    }

    public function create()
    {
        $estados = Estado::all();
        $categorias = Categoria::all();
        return view('articulos.create',compact('categorias', 'estados'));
    }

    public function store(Request $request)
    { 
        $request->validate([
            'titulo' => 'required',
            'descripcion' => 'required',
            'categoria_id' => 'required|exists:articulos_categorias,id',
            'estado_id' => 'required|exists:articulos_estados,id',
            'precio' => 'required',
        ]);
       

        $articulos = $request->only(
            [
                'titulo', 
                'descripcion',
                'precio',
                'estado_id',
                'categoria_id'
            ]
        );

        Articulo::create($articulos);
        return redirect()->route('articulos.index')->with('success', 'Artículo creado exitosamente.');
    }


    public function edit(Articulo $articulo)
    {
        $estados = Estado::all();
        $categorias = Categoria::all();
        return view('articulos.edit',compact('articulo','categorias', 'estados'));
    }

    public function update(Request $request, Articulo $articulo)
    {
        $articulos = $request->only(
            [
                'titulo', 
                'descripcion',
                'precio',
                'estado_id',
                'categoria_id'
            ]
        );

        $articulo->update($articulos);
        return redirect()->route('articulos.index')->with('success', 'Artículo creado exitosamente.');
    } 

    public function destroy(Articulo $articulo)
    {
        $articulo->delete();
        return redirect()->route('articulos.index');
    }
}
