<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        // Traer todos los productos
        $productos = Producto::all();

        return view('productos.index', compact('productos'));
    }
}