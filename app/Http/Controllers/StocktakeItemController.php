<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Models\BookCopy;
use App\Models\Stocktake;
use App\Models\StocktakeItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StocktakeItemController extends Controller
{
    public function store(Request $request, Stocktake $stocktake)
    {
        if (! $stocktake->status->isEditable()) {
            return back()->with('error', 'Item tidak dapat ditambahkan karena sesi stok opname sudah dikunci.');
        }

        $data = $request->validate([
            'book_copy_id' => [
                'required',
                'uuid',
                Rule::exists('book_copies', 'id')->whereNull('deleted_at'),
            ],
            'found_location' => ['nullable', Rule::enum(CopyLocation::class)],
            'found_condition' => ['nullable', Rule::enum(CopyCondition::class)],
            'note' => ['nullable', 'string', 'max:2000'],
        ], [
            'book_copy_id.required' => 'Eksemplar wajib dipilih.',
            'book_copy_id.exists' => 'Eksemplar tidak ditemukan.',
            'found_location.enum' => 'Lokasi ditemukan tidak valid.',
            'found_condition.enum' => 'Kondisi ditemukan tidak valid.',
            'note.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $copy = BookCopy::with('book')->findOrFail($data['book_copy_id']);

        if ($stocktake->shelf_id !== null && $copy->shelf_id !== $stocktake->shelf_id) {
            return back()->with('error', 'Eksemplar tersebut bukan bagian dari rak sesi ini.');
        }

        if ($stocktake->items()->where('book_copy_id', $copy->id)->exists()) {
            return back()->with('error', 'Eksemplar tersebut sudah ada di sesi stok opname ini.');
        }

        $foundLocation = $data['found_location'] ?? null;
        $foundCondition = $data['found_condition'] ?? null;

        $stocktake->items()->create([
            'book_copy_id' => $copy->id,
            'expected_location' => $copy->location?->value,
            'found_location' => $foundLocation,
            'expected_condition' => $copy->condition?->value,
            'found_condition' => $foundCondition,
            'is_matched' => $foundLocation !== null
                && $foundCondition !== null
                && $foundLocation === $copy->location?->value
                && $foundCondition === $copy->condition?->value,
            'note' => ($data['note'] ?? null) ?: null,
        ]);

        return back()->with('success', 'Eksemplar berhasil ditambahkan ke sesi stok opname.');
    }

    public function update(Request $request, Stocktake $stocktake, StocktakeItem $stocktakeItem)
    {
        abort_unless($stocktakeItem->stocktake_id === $stocktake->id, 404);

        if (! $stocktake->status->isEditable()) {
            return back()->with('error', 'Item tidak dapat diubah karena sesi stok opname sudah dikunci.');
        }

        $data = $request->validate([
            'found_location' => ['nullable', Rule::enum(CopyLocation::class)],
            'found_condition' => ['nullable', Rule::enum(CopyCondition::class)],
            'note' => ['nullable', 'string', 'max:2000'],
        ], [
            'found_location.enum' => 'Lokasi ditemukan tidak valid.',
            'found_condition.enum' => 'Kondisi ditemukan tidak valid.',
            'note.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $foundLocation = $data['found_location'] ?? null;
        $foundCondition = $data['found_condition'] ?? null;

        $stocktakeItem->update([
            'found_location' => $foundLocation,
            'found_condition' => $foundCondition,
            'is_matched' => $foundLocation !== null
                && $foundCondition !== null
                && $foundLocation === $stocktakeItem->expected_location
                && $foundCondition === $stocktakeItem->expected_condition,
            'note' => ($data['note'] ?? null) ?: null,
        ]);

        return back()->with('success', 'Hasil pemeriksaan eksemplar berhasil diperbarui.');
    }

    public function destroy(Stocktake $stocktake, StocktakeItem $stocktakeItem)
    {
        abort_unless($stocktakeItem->stocktake_id === $stocktake->id, 404);

        if (! $stocktake->status->isEditable()) {
            return back()->with('error', 'Item tidak dapat dihapus karena sesi stok opname sudah dikunci.');
        }

        $stocktakeItem->delete();

        return back()->with('success', 'Eksemplar berhasil dikeluarkan dari sesi stok opname.');
    }

    public function loadShelf(Stocktake $stocktake)
    {
        if (! $stocktake->status->isEditable()) {
            return back()->with('error', 'Eksemplar tidak dapat dimuat karena sesi stok opname sudah dikunci.');
        }

        if ($stocktake->shelf_id === null) {
            return back()->with('error', 'Pilih rak pada sesi stok opname terlebih dahulu.');
        }

        $existing = $stocktake->items()->pluck('book_copy_id')->all();
        $copies = BookCopy::query()
            ->where('shelf_id', $stocktake->shelf_id)
            ->whereNotIn('id', $existing)
            ->get();

        if ($copies->isEmpty()) {
            return back()->with('error', 'Tidak ada eksemplar baru pada rak ini.');
        }

        $now = now();
        $rows = $copies->map(fn (BookCopy $copy) => [
            'id' => (string) Str::uuid(),
            'stocktake_id' => $stocktake->id,
            'book_copy_id' => $copy->id,
            'expected_location' => $copy->location?->value,
            'found_location' => null,
            'expected_condition' => $copy->condition?->value,
            'found_condition' => null,
            'is_matched' => false,
            'note' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        StocktakeItem::insert($rows);

        return back()->with('success', $copies->count().' eksemplar rak berhasil dimuat ke sesi ini.');
    }
}
