<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Models\BookCopy;
use App\Models\Stocktake;
use App\Models\StocktakeItem;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StocktakeItemEntryController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'stocktake-items',
        ];
    }

    private function formData(): array
    {
        return [
            'stocktakes' => Stocktake::with('shelf')->latest()->get(['id', 'code', 'title', 'shelf_id', 'status']),
            'bookCopies' => BookCopy::with(['book:id,title,isbn', 'shelf:id,code'])
                ->orderBy('inventory_number')
                ->get(['id', 'book_id', 'shelf_id', 'inventory_number', 'barcode', 'location', 'condition']),
            'locations' => collect(CopyLocation::cases())->map(fn ($l) => ['value' => $l->value, 'label' => $l->label()])->values(),
            'conditions' => collect(CopyCondition::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values(),
        ];
    }

    public function index()
    {
        $items = StocktakeItem::query()
            ->with(['stocktake:id,code,title,status', 'bookCopy.book:id,title,isbn', 'bookCopy.shelf:id,code'])
            ->latest()
            ->get();

        return view('modules.stocktake-items.index', array_merge($this->shellData(), [
            'items' => $items,
            'total' => $items->count(),
            'stocktakes' => Stocktake::orderByDesc('created_at')->get(['id', 'code', 'title']),
        ]));
    }

    public function create(Request $request)
    {
        return view('modules.stocktake-items.create', array_merge($this->shellData(), $this->formData(), [
            'item' => new StocktakeItem([
                'stocktake_id' => $request->query('stocktake'),
                'book_copy_id' => $request->query('book_copy'),
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $stocktake = Stocktake::findOrFail($data['stocktake_id']);
        if (! $stocktake->status->isEditable()) {
            return back()->withInput()->with('error', 'Sesi stok opname sudah dikunci.');
        }
        $copy = BookCopy::with('book')->findOrFail($data['book_copy_id']);
        if ($stocktake->shelf_id !== null && $copy->shelf_id !== $stocktake->shelf_id) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar bukan bagian dari rak sesi ini.']);
        }
        if ($stocktake->items()->where('book_copy_id', $copy->id)->exists()) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar sudah ada di sesi stok opname ini.']);
        }

        $item = StocktakeItem::create($this->payload($data, $copy->location?->value, $copy->condition?->value));

        return redirect()->route('stocktake-items.show', $item)->with('success', 'Item stok opname berhasil disimpan.');
    }

    public function show(StocktakeItem $stocktakeItem)
    {
        $stocktakeItem->load(['stocktake.shelf', 'stocktake.creator', 'bookCopy.book', 'bookCopy.shelf']);

        return view('modules.stocktake-items.show', array_merge($this->shellData(), ['item' => $stocktakeItem]));
    }

    public function edit(StocktakeItem $stocktakeItem)
    {
        $stocktakeItem->load(['stocktake', 'bookCopy.book']);

        return view('modules.stocktake-items.edit', array_merge($this->shellData(), $this->formData(), ['item' => $stocktakeItem]));
    }

    public function update(Request $request, StocktakeItem $stocktakeItem)
    {
        $data = $this->validated($request, $stocktakeItem);
        $stocktake = Stocktake::findOrFail($data['stocktake_id']);
        if (! $stocktake->status->isEditable()) {
            return back()->withInput()->with('error', 'Sesi stok opname sudah dikunci.');
        }
        $copy = BookCopy::with('book')->findOrFail($data['book_copy_id']);
        if ($stocktake->shelf_id !== null && $copy->shelf_id !== $stocktake->shelf_id) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar bukan bagian dari rak sesi ini.']);
        }
        $duplicate = $stocktake->items()->where('book_copy_id', $copy->id)->where('id', '!=', $stocktakeItem->id)->exists();
        if ($duplicate) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar sudah ada di sesi stok opname ini.']);
        }

        $stocktakeItem->update($this->payload($data, $copy->location?->value, $copy->condition?->value));

        return redirect()->route('stocktake-items.show', $stocktakeItem)->with('success', 'Item stok opname berhasil diperbarui.');
    }

    public function destroy(StocktakeItem $stocktakeItem)
    {
        $stocktakeItem->load('stocktake');
        if ($stocktakeItem->stocktake && ! $stocktakeItem->stocktake->status->isEditable()) {
            return redirect()->route('stocktake-items.index')->with('error', 'Item tidak dapat dihapus karena sesi stok opname sudah dikunci.');
        }
        $stocktakeItem->delete();

        return redirect()->route('stocktake-items.index')->with('success', 'Item stok opname berhasil dihapus.');
    }

    private function validated(Request $request, ?StocktakeItem $item = null): array
    {
        $data = $request->validate([
            'stocktake_id' => ['required', 'uuid', 'exists:stocktakes,id'],
            'book_copy_id' => ['required', 'uuid', Rule::exists('book_copies', 'id')->whereNull('deleted_at')],
            'found_location' => ['nullable', Rule::enum(CopyLocation::class)],
            'found_condition' => ['nullable', Rule::enum(CopyCondition::class)],
            'note' => ['nullable', 'string', 'max:2000'],
        ], [
            'stocktake_id.required' => 'Sesi stok opname wajib dipilih.',
            'stocktake_id.exists' => 'Sesi stok opname tidak ditemukan.',
            'book_copy_id.required' => 'Eksemplar wajib dipilih.',
            'book_copy_id.exists' => 'Eksemplar tidak ditemukan.',
            'found_location.enum' => 'Lokasi ditemukan tidak valid.',
            'found_condition.enum' => 'Kondisi ditemukan tidak valid.',
        ]);
        foreach (['found_location', 'found_condition', 'note'] as $key) {
            if (($data[$key] ?? '') === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function payload(array $data, ?string $expectedLocation, ?string $expectedCondition): array
    {
        $foundLocation = $data['found_location'] ?? null;
        $foundCondition = $data['found_condition'] ?? null;

        return [
            'stocktake_id' => $data['stocktake_id'],
            'book_copy_id' => $data['book_copy_id'],
            'expected_location' => $expectedLocation,
            'found_location' => $foundLocation,
            'expected_condition' => $expectedCondition,
            'found_condition' => $foundCondition,
            'is_matched' => $foundLocation !== null && $foundCondition !== null
                && $foundLocation === $expectedLocation && $foundCondition === $expectedCondition,
            'note' => $data['note'] ?? null,
        ];
    }
}
