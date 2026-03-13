<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class TermosController extends Controller
{
    public function index()
    {
        $termos = Producto::where('categoria_id', 2)->get(); // 2 = ID de la categoría Termos
        return view('categorias.termos', compact('termos'));
    }
}