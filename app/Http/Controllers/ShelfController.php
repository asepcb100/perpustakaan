<?php

namespace App\Http\Controllers;

use App\Models\Shelf;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShelfController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'shelves',
        ];
    }

    public function index()
    {
        $shelves = Shelf::query()
            ->withCount('books')
            ->orderBy('code')
            ->get();

        return view('modules.shelves.index', array_merge($this->shellData(), [
            'shelves' => $shelves,
            'total' => $shelves->count(),
        ]));
    }

    public function create()
    {
        return view('modules.shelves.create', array_merge($this->shellData(), [
            'shelf' => new Shelf(),
        ]));
    }

    public function store(Request $request)
    {
        Shelf::create($this->validated($request));

        return redirect()
            ->route('shelves.index')
            ->with('success', 'Rak berhasil disimpan.');
    }

    public function edit(Shelf $shelf)
    {
        return view('modules.shelves.edit', array_merge($this->shellData(), [
            'shelf' => $shelf,
        ]));
    }

    public function update(Request $request, Shelf $shelf)
    {
        $shelf->update($this->validated($request, $shelf));

        return redirect()
            ->route('shelves.index')
            ->with('success', 'Rak berhasil diperbarui.');
    }

    public function destroy(Shelf $shelf)
    {
        if ($shelf->books()->exists()) {
            return redirect()
                ->route('shelves.index')
                ->with('error', 'Rak tidak dapat dihapus karena masih dipakai oleh buku.');
        }

        $shelf->delete();

        return redirect()
            ->route('shelves.index')
            ->with('success', 'Rak berhasil dihapus.');
    }

    private function validated(Request $request, ?Shelf $shelf = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:30', 'alpha_dash', Rule::unique(Shelf::class)->ignore($shelf?->id)],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ], [
            'code.required' => 'Kode rak wajib diisi.',
            'code.unique' => 'Kode rak sudah digunakan.',
            'code.alpha_dash' => 'Kode hanya boleh huruf, angka, strip, dan garis bawah.',
            'code.max' => 'Kode maksimal 30 karakter.',
            'name.required' => 'Nama rak wajib diisi.',
        ]);
    }
}
