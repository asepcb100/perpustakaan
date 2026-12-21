<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublisherController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'publishers',
        ];
    }

    public function index()
    {
        $publishers = Publisher::query()
            ->withCount('books')
            ->orderBy('name')
            ->get();

        return view('modules.publishers.index', array_merge($this->shellData(), [
            'publishers' => $publishers,
            'total' => $publishers->count(),
            'totalBooks' => $publishers->sum('books_count'),
        ]));
    }

    public function create()
    {
        return view('modules.publishers.create', array_merge($this->shellData(), [
            'publisher' => new Publisher,
        ]));
    }

    public function show(Publisher $publisher)
    {
        $publisher->load(['books' => fn ($query) => $query
            ->with('category')
            ->withCount('copies')
            ->orderBy('title'),
        ]);

        return view('modules.publishers.show', array_merge($this->shellData(), [
            'publisher' => $publisher,
            'totalBooks' => $publisher->books->count(),
            'totalCopies' => $publisher->books->sum('copies_count'),
        ]));
    }

    public function store(Request $request)
    {
        Publisher::create($this->validated($request));

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Penerbit berhasil disimpan.');
    }

    public function quickStore(Request $request)
    {
        $publisher = Publisher::create($this->validated($request));

        return response()->json([
            'publisher' => [
                'id' => $publisher->id,
                'name' => $publisher->name,
                'city' => $publisher->city,
            ],
        ], 201);
    }

    public function edit(Publisher $publisher)
    {
        return view('modules.publishers.edit', array_merge($this->shellData(), [
            'publisher' => $publisher,
        ]));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $publisher->update($this->validated($request, $publisher));

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Penerbit berhasil diperbarui.');
    }

    public function destroy(Publisher $publisher)
    {
        if ($publisher->books()->exists()) {
            return redirect()
                ->route('publishers.index')
                ->with('error', 'Penerbit tidak dapat dihapus karena masih memiliki buku.');
        }

        $publisher->delete();

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Penerbit berhasil dihapus.');
    }

    private function validated(Request $request, ?Publisher $publisher = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique(Publisher::class)->ignore($publisher?->id)],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:3000'],
        ], [
            'name.required' => 'Nama penerbit wajib diisi.',
            'name.unique' => 'Nama penerbit sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
        ]);

        foreach (['city', 'address', 'phone', 'email', 'website', 'note'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }
}
