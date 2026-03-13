<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class PrendasController extends Controller
{
    public function index()
    {
        // 1 = ID de la categoría Prendas en tu tabla 'categorias'
        $prendas = Producto::where('categoria_id', 1)->get(); 
        return view('categorias.Prendas', compact('prendas'));
    }
}