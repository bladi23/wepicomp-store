<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PcBuilder
{
    private const SESSION_KEY = 'pc_builder';

    public function steps(): array
    {
        return [
            ['slug' => 'procesador', 'name' => 'Procesador', 'description' => 'El cerebro del equipo.', 'required' => true],
            ['slug' => 'placa-madre', 'name' => 'Placa madre', 'description' => 'Mostramos únicamente placas con el socket correcto.', 'required' => true],
            ['slug' => 'memoria-ram', 'name' => 'Memoria RAM', 'description' => 'Compatible con el tipo de memoria de la placa.', 'required' => true],
            ['slug' => 'almacenamiento', 'name' => 'Almacenamiento', 'description' => 'Elige el espacio para sistema y archivos.', 'required' => true],
            ['slug' => 'tarjeta-grafica', 'name' => 'Tarjeta gráfica', 'description' => 'Potencia visual para juegos y trabajo.', 'required' => true],
            ['slug' => 'gabinete', 'name' => 'Gabinete', 'description' => 'Debe admitir el formato de la placa madre.', 'required' => true],
            ['slug' => 'fuente-poder', 'name' => 'Fuente de poder', 'description' => 'Con potencia suficiente para la tarjeta gráfica.', 'required' => true],
            ['slug' => 'refrigeracion', 'name' => 'Refrigeración', 'description' => 'Compatible con el socket seleccionado.', 'required' => true],
            ['slug' => 'monitor', 'name' => 'Monitor', 'description' => 'Complemento opcional para tu configuración.', 'required' => false],
        ];
    }

    public function selected(): Collection
    {
        $ids = array_filter(session(self::SESSION_KEY, []));

        if ($ids === []) {
            return collect();
        }

        return Product::query()->with('category')->whereIn('id', $ids)->get()->keyBy('category.slug');
    }

    public function options(string $slug): Collection
    {
        $selected = $this->selected();
        $query = Product::query()
            ->with('category')
            ->where('activo', true)
            ->where('stock', '>', 0)
            ->whereHas('category', fn (Builder $query) => $query->where('active', true)->where('slug', $slug));

        if ($slug === 'placa-madre' && $socket = $selected->get('procesador')?->socket) {
            $query->where('socket', $socket);
        }

        if ($slug === 'memoria-ram' && $ramType = ($selected->get('placa-madre')?->tipo_ram ?? $selected->get('procesador')?->tipo_ram)) {
            $query->where('tipo_ram', $ramType);
        }

        if ($slug === 'gabinete' && $format = $selected->get('placa-madre')?->formato) {
            $query->where(function (Builder $query) use ($format) {
                $query->where('formato', $format)
                    ->orWhere('formato', 'like', $format.',%')
                    ->orWhere('formato', 'like', '%,'.$format)
                    ->orWhere('formato', 'like', '%,'.$format.',%');
            });
        }

        if ($slug === 'fuente-poder' && $watts = $selected->get('tarjeta-grafica')?->potencia_recomendada_w) {
            $query->where('potencia_w', '>=', $watts);
        }

        if ($slug === 'refrigeracion' && $socket = $selected->get('procesador')?->socket) {
            $query->where(function (Builder $query) use ($socket) {
                $query->where('socket', $socket)
                    ->orWhere('socket', 'like', $socket.',%')
                    ->orWhere('socket', 'like', '%,'.$socket)
                    ->orWhere('socket', 'like', '%,'.$socket.',%');
            });
        }

        return $query->orderBy('precio')->get();
    }

    public function choose(string $slug, Product $product): bool
    {
        if (! $this->options($slug)->contains('id', $product->id)) {
            return false;
        }

        $config = session(self::SESSION_KEY, []);
        $stepSlugs = collect($this->steps())->pluck('slug');
        $position = $stepSlugs->search($slug);

        foreach ($stepSlugs->slice($position + 1) as $laterSlug) {
            unset($config[$laterSlug]);
        }

        $config[$slug] = $product->id;
        session([self::SESSION_KEY => $config]);

        return true;
    }

    public function remove(string $slug): void
    {
        $config = session(self::SESSION_KEY, []);
        $stepSlugs = collect($this->steps())->pluck('slug');
        $position = $stepSlugs->search($slug);

        if ($position === false) {
            return;
        }

        foreach ($stepSlugs->slice($position) as $affectedSlug) {
            unset($config[$affectedSlug]);
        }

        session([self::SESSION_KEY => $config]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function isComplete(): bool
    {
        $selected = $this->selected();

        return collect($this->steps())
            ->where('required', true)
            ->every(fn (array $step) => $selected->has($step['slug']));
    }

    public function total(): float
    {
        return (float) $this->selected()->sum(fn (Product $product) => (float) $product->precio);
    }
}
