<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('places')->orderBy('name')->get(),
            'editing' => null,
        ]);
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('places')->orderBy('name')->get(),
            'editing' => $category,
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Category::create($data + ['slug' => Str::slug($data['name'])]);

        return redirect()->route('admin.categories.index')->with('status', 'Kategori ditambahkan.');
    }

    public function update(StoreCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $category->update($data + ['slug' => Str::slug($data['name'])]);

        return redirect()->route('admin.categories.index')->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->places()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih dipakai oleh tempat. Pindahkan tempat terlebih dahulu.']);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Kategori dihapus.');
    }
}
