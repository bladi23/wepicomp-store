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
        $complete = $builder->isComplete();
        $showSummary = $request->boolean('resumen') && $complete;
        $firstIncomplete = collect($steps)->search(fn (array $step) => ! $builder->isStepComplete($step['slug']));
        $maximumStep = $firstIncomplete === false ? count($steps) : $firstIncomplete + 1;
        $currentNumber = min(max((int) $request->integer('paso', 1), 1), $maximumStep);
        $currentStep = $steps[$currentNumber - 1];
        $options = $showSummary
            ? collect()
            : $builder->options($currentStep['slug'], $request->only(['buscar', 'tipo']));

        return view('pc-builder.index', [
            'steps' => $steps,
            'selected' => $selected,
            'currentStep' => $currentStep,
            'currentNumber' => $currentNumber,
            'showSummary' => $showSummary,
            'options' => $options,
            'quantityLimits' => $options->mapWithKeys(fn (Product $product) => [
                $product->id => $builder->maxQuantity($currentStep['slug'], $product),
            ]),
            'selectedQuantityLimit' => $selected->get($currentStep['slug'])
                ? $builder->maxQuantity($currentStep['slug'], $selected->get($currentStep['slug']))
                : 1,
            'total' => $builder->total(),
            'complete' => $complete,
            'usesIncludedCooler' => $builder->usesIncludedCooler(),
            'quantities' => $builder->quantities(),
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

        $nextStep = min($index + 2, $steps->count());
        $destination = $index === $steps->count() - 1 && $builder->isComplete()
            ? ['resumen' => 1]
            : ['paso' => $nextStep];

        return redirect()->route('pc-builder.index', $destination)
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

    public function updateQuantity(string $step, Request $request, PcBuilder $builder): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        if (! $builder->updateQuantity($step, $validated['quantity'])) {
            return back()->withErrors(['builder' => 'La cantidad supera los slots, la capacidad o el máximo permitido.']);
        }

        return back()->with('status', 'Cantidad actualizada correctamente.');
    }

    public function addToCart(PcBuilder $builder, Cart $cart): RedirectResponse
    {
        if (! $builder->isComplete()) {
            return back()->withErrors(['builder' => 'Completa los componentes obligatorios antes de continuar.']);
        }

        foreach ($builder->selected() as $slug => $product) {
            if ($product->stock < $builder->quantity($slug)) {
                return back()->withErrors(['builder' => "{$product->nombre} ya no tiene stock disponible."]);
            }
        }

        foreach ($builder->selected() as $slug => $product) {
            $cart->put($product, max($builder->quantity($slug), $cart->quantity($product)));
        }

        session(['cart_pc_build' => true]);

        $builder->clear();

        return redirect()->route('cart.index')->with('status', 'Configuración agregada al carrito.');
    }
}
