<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CategoryController extends Controller
{
    public function show($slug)
    {
        // Traer productos filtrando por categoría
        $productos = Producto::where('categoria', $slug)->get();

        // Retornar la vista con los productos
        return view('categorias.index', compact('productos', 'slug'));
    }
    public function stanley()
{
    return view('termos.stanley');
}
}