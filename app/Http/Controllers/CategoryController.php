<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'categories',
        ];
    }

    public function index()
    {
        $categories = Category::query()
            ->withCount('books')
            ->orderBy('code')
            ->get();

        return view('modules.categories.index', array_merge($this->shellData(), [
            'categories' => $categories,
            'total' => $categories->count(),
            'totalBooks' => \App\Models\Book::count(),
        ]));
    }

    public function create()
    {
        return view('modules.categories.create', array_merge($this->shellData(), [
            'category' => new Category(),
        ]));
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil disimpan.');
    }

    public function edit(Category $category)
    {
        return view('modules.categories.edit', array_merge($this->shellData(), [
            'category' => $category,
        ]));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh buku.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique(Category::class)->ignore($category?->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'code.required' => 'Kode kategori wajib diisi.',
            'code.unique' => 'Kode kategori sudah digunakan.',
            'code.alpha_dash' => 'Kode hanya boleh huruf, angka, strip, dan garis bawah.',
            'code.max' => 'Kode maksimal 20 karakter.',
            'name.required' => 'Nama kategori wajib diisi.',
        ]);
    }
}
