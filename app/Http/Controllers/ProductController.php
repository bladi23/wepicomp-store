<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function home(): View
    {
        $categorias = Category::query()
            ->where('active', true)
            ->whereHas('products', fn ($query) => $query->where('activo', true))
            ->withCount(['products' => fn ($query) => $query->where('activo', true)])
            ->orderBy('name')
            ->limit(8)
            ->get();

        $productos = Product::query()
            ->with('category')
            ->where('activo', true)
            ->whereHas('category', fn ($query) => $query->where('active', true))
            ->latest()
            ->limit(6)
            ->get();

        return view('home', compact('categorias', 'productos'));
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'integer', 'exists:categories,id'],
            'orden' => ['nullable', 'in:nombre_asc,nombre_desc,precio_asc,precio_desc,recientes'],
        ]);

        $productos = Product::query()
            ->with('category')
            ->where('activo', true)
            ->whereHas('category', fn ($query) => $query->where('active', true))
            ->when($filters['buscar'] ?? null, function ($query, $search) {
                $search = trim($search);

                $query->where(function ($query) use ($search) {
                    $query->where('nombre', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('descripcion', 'like', "%{$search}%");
                });
            })
            ->when($filters['categoria'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($filters['orden'] ?? 'nombre_asc', function ($query, $order) {
                match ($order) {
                    'nombre_desc' => $query->orderByDesc('nombre'),
                    'precio_asc' => $query->orderBy('precio')->orderBy('nombre'),
                    'precio_desc' => $query->orderByDesc('precio')->orderBy('nombre'),
                    'recientes' => $query->latest(),
                    default => $query->orderBy('nombre'),
                };
            })
            ->paginate(9)
            ->withQueryString();

        $categorias = Category::query()
            ->where('active', true)
            ->whereHas('products', fn ($query) => $query->where('activo', true))
            ->orderBy('name')
            ->get();

        return view('catalogo', compact('productos', 'categorias'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->activo && $product->category?->active, 404);

        return view('products.show', compact('product'));
    }
}
