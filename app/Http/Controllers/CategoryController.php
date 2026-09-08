<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', [
            'categories' => Category::query()->withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['active'] = (bool) ($data['active'] ?? false);
        Category::create($data);

        return back()->with('status', 'Categoría creada correctamente.');
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name'], $category);
        $data['active'] = (bool) ($data['active'] ?? false);
        $category->update($data);

        return back()->with('status', 'Categoría actualizada correctamente.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'No se puede eliminar una categoría que contiene productos.']);
        }

        $category->delete();

        return back()->with('status', 'Categoría eliminada correctamente.');
    }

    private function uniqueSlug(string $name, ?Category $current = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $suffix = 2;

        while (Category::query()->where('slug', $slug)->when($current, fn ($query) => $query->whereKeyNot($current->id))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
