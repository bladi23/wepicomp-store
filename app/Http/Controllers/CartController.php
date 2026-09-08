<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Cart $cart): View
    {
        return view('cart.index', ['items' => $cart->items(), 'subtotal' => $cart->subtotal()]);
    }

    public function store(Product $product, Cart $cart): RedirectResponse
    {
        abort_unless($product->activo && $product->category?->active, 404);

        $quantity = $cart->quantity($product) + 1;

        if ($quantity > $product->stock) {
            return back()->withErrors(['cart' => 'No hay más unidades disponibles de este producto.']);
        }

        $cart->put($product, $quantity);

        return back()->with('status', 'Producto agregado al carrito.');
    }

    public function update(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.$product->stock]]);
        $cart->put($product, (int) $validated['quantity']);

        return back()->with('status', 'Cantidad actualizada.');
    }

    public function destroy(Product $product, Cart $cart): RedirectResponse
    {
        $cart->remove($product);

        return back()->with('status', 'Producto retirado del carrito.');
    }

    public function clear(Cart $cart): RedirectResponse
    {
        $cart->clear();

        return back()->with('status', 'Carrito vaciado.');
    }
}
