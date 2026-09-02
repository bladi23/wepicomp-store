<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $productos = Product::query()
            ->with('category')
            ->where('activo', true)
            ->whereHas('category', fn ($query) => $query->where('active', true))
            ->orderBy('nombre')
            ->get();

        return view('catalogo', compact('productos'));
    }
}
