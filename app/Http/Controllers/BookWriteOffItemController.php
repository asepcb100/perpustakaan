<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Models\BookCopy;
use App\Models\BookWriteOff;
use App\Models\BookWriteOffItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookWriteOffItemController extends Controller
{
    public function store(Request $request, BookWriteOff $bookWriteOff)
    {
        if (! $bookWriteOff->status->isEditable()) {
            return back()->with('error', 'Item tidak dapat ditambahkan karena dokumen penghapusan sudah dikunci.');
        }

        $data = $this->validated($request);
        $copy = BookCopy::with('book')->findOrFail($data['book_copy_id']);
        if ($bookWriteOff->items()->where('book_copy_id', $copy->id)->exists()) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar tersebut sudah ada di dokumen ini.']);
        }

        $bookWriteOff->items()->create([
            'book_copy_id' => $copy->id,
            'condition' => $data['condition'] ?? $copy->condition?->value,
            'book_value' => $data['book_value'] ?? $copy->purchase_price,
            'reason' => $data['reason'] ?? null,
            'note' => $data['note'] ?? null,
        ]);

        $this->syncTotal($bookWriteOff);

        return back()->with('success', 'Item penghapusan berhasil ditambahkan.');
    }

    public function update(Request $request, BookWriteOff $bookWriteOff, BookWriteOffItem $bookWriteOffItem)
    {
        abort_unless($bookWriteOffItem->write_off_id === $bookWriteOff->id, 404);
        if (! $bookWriteOff->status->isEditable()) {
            return back()->with('error', 'Item tidak dapat diubah karena dokumen penghapusan sudah dikunci.');
        }

        $data = $this->validated($request, $bookWriteOffItem);
        $copy = BookCopy::findOrFail($data['book_copy_id']);
        $duplicate = $bookWriteOff->items()->where('book_copy_id', $copy->id)->where('id', '!=', $bookWriteOffItem->id)->exists();
        if ($duplicate) {
            return back()->withInput()->withErrors(['book_copy_id' => 'Eksemplar tersebut sudah ada di dokumen ini.']);
        }

        $bookWriteOffItem->update([
            'book_copy_id' => $copy->id,
            'condition' => $data['condition'] ?? null,
            'book_value' => $data['book_value'] ?? null,
            'reason' => $data['reason'] ?? null,
            'note' => $data['note'] ?? null,
        ]);

        $this->syncTotal($bookWriteOff);

        return back()->with('success', 'Item penghapusan berhasil diperbarui.');
    }

    public function destroy(BookWriteOff $bookWriteOff, BookWriteOffItem $bookWriteOffItem)
    {
        abort_unless($bookWriteOffItem->write_off_id === $bookWriteOff->id, 404);
        if (! $bookWriteOff->status->isEditable()) {
            return back()->with('error', 'Item tidak dapat dihapus karena dokumen penghapusan sudah dikunci.');
        }

        $bookWriteOffItem->delete();
        $this->syncTotal($bookWriteOff);

        return back()->with('success', 'Item penghapusan berhasil dihapus.');
    }

    private function validated(Request $request, ?BookWriteOffItem $item = null): array
    {
        $data = $request->validate([
            'book_copy_id' => ['required', 'uuid', Rule::exists('book_copies', 'id')->whereNull('deleted_at')],
            'condition' => ['nullable', Rule::enum(CopyCondition::class)],
            'book_value' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'reason' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
        ], [
            'book_copy_id.required' => 'Eksemplar wajib dipilih.',
            'book_copy_id.exists' => 'Eksemplar tidak ditemukan.',
            'condition.enum' => 'Kondisi tidak valid.',
            'book_value.numeric' => 'Nilai buku harus berupa angka.',
        ]);

        foreach (['condition', 'book_value', 'reason', 'note'] as $key) {
            if (($data[$key] ?? '') === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function syncTotal(BookWriteOff $bookWriteOff): void
    {
        $bookWriteOff->update([
            'total_value' => (float) $bookWriteOff->items()->sum('book_value'),
        ]);
    }
}
