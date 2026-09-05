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

        $ofertas = Product::query()
            ->with('category')
            ->where('activo', true)
            ->whereHas('category', fn ($query) => $query->where('active', true))
            ->onSale()
            ->orderByDesc('discount_percent')
            ->limit(8)
            ->get();

        $brandBanners = collect([
            ['name' => 'ASUS', 'eyebrow' => 'Rendimiento sin límites', 'message' => 'Placas madre y tarjetas gráficas para llevar tu equipo al siguiente nivel.'],
            ['name' => 'DeepCool', 'eyebrow' => 'Temperaturas bajo control', 'message' => 'Gabinetes y refrigeración para un ensamble fresco, limpio y potente.'],
            ['name' => 'Cougar', 'eyebrow' => 'Tu espacio gamer', 'message' => 'Diseño, comodidad y personalidad para completar tu estación de juego.'],
            ['name' => 'Gigabyte', 'eyebrow' => 'Tecnología preparada para jugar', 'message' => 'Gráficas, monitores y fuentes para configuraciones de alto rendimiento.'],
        ])->map(function (array $banner): array {
            $brandProducts = Product::query()
                ->where('activo', true)
                ->where('brand', $banner['name'])
                ->whereHas('category', fn ($query) => $query->where('active', true))
                ->get();
            $banner['products_count'] = $brandProducts->count();
            $banner['featured_product'] = $brandProducts->first(fn (Product $product) => $product->imageSource())
                ?? $brandProducts->first();

            return $banner;
        });

        return view('home', compact('categorias', 'productos', 'ofertas', 'brandBanners'));
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'integer', 'exists:categories,id'],
            'marca' => ['nullable', 'string', 'max:80'],
            'oferta' => ['nullable', 'boolean'],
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
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('descripcion', 'like', "%{$search}%");
                });
            })
            ->when($filters['categoria'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($filters['marca'] ?? null, fn ($query, $brand) => $query->where('brand', $brand))
            ->when($filters['oferta'] ?? false, fn ($query) => $query->onSale())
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

        $marcas = Product::query()
            ->where('activo', true)
            ->whereNotNull('brand')
            ->whereHas('category', fn ($query) => $query->where('active', true))
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('catalogo', compact('productos', 'categorias', 'marcas'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->activo && $product->category?->active, 404);

        return view('products.show', compact('product'));
    }
}
