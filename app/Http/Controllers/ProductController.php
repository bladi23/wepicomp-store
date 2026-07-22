<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class ProductController extends Controller
{
    public function index()
    {
        // Traemos todo el inventario de la base de datos.
        $productos = Product::all();

        //Enviamos todo eso a una vista "catalogo"
        return view('catalogo', compact('productos'));
    }
}
