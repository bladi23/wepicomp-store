<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use App\Support\PcBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PcBuilderController extends Controller
{
    public function index(Request $request, PcBuilder $builder): View
    {
        $steps = $builder->steps();
        $selected = $builder->selected();
        $firstIncomplete = collect($steps)->search(fn (array $step) => ! $builder->isStepComplete($step['slug']));
        $maximumStep = $firstIncomplete === false ? count($steps) : $firstIncomplete + 1;
        $currentNumber = min(max((int) $request->integer('paso', 1), 1), $maximumStep);
        $currentStep = $steps[$currentNumber - 1];

        return view('pc-builder.index', [
            'steps' => $steps,
            'selected' => $selected,
            'currentStep' => $currentStep,
            'currentNumber' => $currentNumber,
            'options' => $builder->options($currentStep['slug'], $request->only(['buscar', 'tipo'])),
            'total' => $builder->total(),
            'complete' => $builder->isComplete(),
            'usesIncludedCooler' => $builder->usesIncludedCooler(),
        ]);
    }

    public function select(Product $product, Request $request, PcBuilder $builder): RedirectResponse
    {
        $validated = $request->validate(['step' => ['required', 'string']]);
        $steps = collect($builder->steps());
        $index = $steps->search(fn (array $step) => $step['slug'] === $validated['step']);
        abort_if($index === false, 404);

        if (! $builder->choose($validated['step'], $product)) {
            return back()->withErrors(['builder' => 'Este componente no es compatible con la configuración actual.']);
        }

        return redirect()->route('pc-builder.index', ['paso' => min($index + 2, $steps->count())])
            ->with('status', 'Componente seleccionado correctamente.');
    }

    public function remove(string $step, PcBuilder $builder): RedirectResponse
    {
        $builder->remove($step);

        return redirect()->route('pc-builder.index')->with('status', 'Selección actualizada.');
    }

    public function clear(PcBuilder $builder): RedirectResponse
    {
        $builder->clear();

        return redirect()->route('pc-builder.index')->with('status', 'Configuración reiniciada.');
    }

    public function skipCooling(PcBuilder $builder): RedirectResponse
    {
        if (! $builder->skipIncludedCooler()) {
            return back()->withErrors(['builder' => 'Este procesador no incluye refrigeración de fábrica.']);
        }

        return redirect()->route('pc-builder.index', ['paso' => 9])
            ->with('status', 'Se utilizará el cooler incluido con el procesador.');
    }

    public function addToCart(PcBuilder $builder, Cart $cart): RedirectResponse
    {
        if (! $builder->isComplete()) {
            return back()->withErrors(['builder' => 'Completa los componentes obligatorios antes de continuar.']);
        }

        foreach ($builder->selected() as $product) {
            if ($product->stock < 1) {
                return back()->withErrors(['builder' => "{$product->nombre} ya no tiene stock disponible."]);
            }
        }

        foreach ($builder->selected() as $product) {
            $cart->put($product, max(1, $cart->quantity($product)));
        }

        session(['cart_pc_build' => true]);

        $builder->clear();

        return redirect()->route('cart.index')->with('status', 'Configuración agregada al carrito.');
    }
}
