<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class MochilaController extends Controller
{
    public function index()
    {
        $mochilas = Producto::paginate(8);
        return view('categorias.mochilas', compact('mochilas'));
    }
}
