<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\StocktakeStatus;
use App\Models\BookCopy;
use App\Models\Shelf;
use App\Models\Stocktake;
use App\Models\User;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StocktakeController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'stocktakes',
        ];
    }

    private function formData(): array
    {
        return [
            'shelves' => Shelf::orderBy('code')->get(),
            'users' => User::orderBy('name')->get(),
            'statuses' => StocktakeStatus::cases(),
        ];
    }

    public function index()
    {
        $stocktakes = Stocktake::query()
            ->with(['shelf', 'creator'])
            ->withCount([
                'items',
                'items as matched_items_count' => fn ($query) => $query->where('is_matched', true),
            ])
            ->latest()
            ->get();

        $rows = $stocktakes->map(function (Stocktake $stocktake) {
            $status = $stocktake->status;
            $items = (int) $stocktake->items_count;
            $matched = (int) $stocktake->matched_items_count;

            return [
                'id' => $stocktake->id,
                'code' => $stocktake->code,
                'title' => $stocktake->title,
                'shelf' => $stocktake->shelf?->code ?: 'Semua rak',
                'status' => $status->value,
                'status_label' => $status->label(),
                'status_class' => match ($status) {
                    StocktakeStatus::Draft => 'bg-[#f2f2f2] text-[#606060]',
                    StocktakeStatus::Berlangsung => 'bg-[#E8EEFB] text-[#2f5fb3]',
                    StocktakeStatus::Selesai => 'bg-[#E7F5F0] text-[#23866F]',
                    StocktakeStatus::Dibatalkan => 'bg-[#fdf2f1] text-[#c0392b]',
                },
                'items_count' => $items,
                'matched_count' => $matched,
                'progress' => $items > 0 ? (int) round(($matched / $items) * 100) : 0,
                'started_at' => $stocktake->started_at?->translatedFormat('d M Y H.i') ?: '-',
                'started_at_value' => $stocktake->started_at?->format('Y-m-d H:i:s') ?: '',
                'creator' => $stocktake->creator?->name ?: '-',
                'can_delete' => in_array($status, [StocktakeStatus::Draft, StocktakeStatus::Dibatalkan], true),
                'show_url' => route('stocktakes.show', $stocktake),
                'edit_url' => route('stocktakes.edit', $stocktake),
                'delete_url' => route('stocktakes.destroy', $stocktake),
                'search' => mb_strtolower(implode(' ', array_filter([
                    $stocktake->code,
                    $stocktake->title,
                    $stocktake->shelf?->code,
                    $stocktake->shelf?->name,
                    $stocktake->creator?->name,
                    $status->label(),
                    $stocktake->note,
                ]))),
            ];
        })->values()->all();

        $statusOptions = collect(StocktakeStatus::cases())->map(fn (StocktakeStatus $status) => [
            'value' => $status->value,
            'label' => $status->label(),
        ])->values()->all();

        return view('modules.stocktakes.index', array_merge($this->shellData(), [
            'rows' => $rows,
            'statusOptions' => $statusOptions,
            'summary' => [
                'total' => $stocktakes->count(),
                'active' => $stocktakes->where('status', StocktakeStatus::Berlangsung)->count(),
                'done' => $stocktakes->where('status', StocktakeStatus::Selesai)->count(),
                'items' => $stocktakes->sum('items_count'),
            ],
        ]));
    }

    public function create()
    {
        return view('modules.stocktakes.create', array_merge($this->shellData(), $this->formData(), [
            'stocktake' => new Stocktake([
                'code' => $this->nextNumber(),
                'title' => 'Stok Opname '.now()->translatedFormat('F Y'),
                'status' => StocktakeStatus::Draft,
                'created_by' => auth()->id(),
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $status = StocktakeStatus::from($data['status']);

        $data['code'] = $this->nextNumber();
        $data['started_at'] = $status === StocktakeStatus::Draft ? null : now();
        $data['finished_at'] = $status === StocktakeStatus::Selesai ? now() : null;

        $stocktake = Stocktake::create($data);

        return redirect()
            ->route('stocktakes.show', $stocktake)
            ->with('success', 'Sesi stok opname berhasil dibuat.');
    }

    public function show(Stocktake $stocktake)
    {
        $stocktake->load(['shelf', 'creator', 'items.bookCopy.book', 'items.bookCopy.shelf']);

        $items = $stocktake->items
            ->sortBy(fn ($item) => mb_strtolower($item->bookCopy?->book?->title ?? ''))
            ->values();

        $stocktake->setRelation('items', $items);
        $totalItems = $items->count();
        $matched = $items->where('is_matched', true)->count();
        $unchecked = $items->filter(fn ($item) => $item->found_location === null && $item->found_condition === null)->count();

        $existingCopyIds = $items->pluck('book_copy_id')->all();
        $availableCopies = BookCopy::query()
            ->with(['book:id,title', 'shelf:id,code'])
            ->when($stocktake->shelf_id, fn ($query) => $query->where('shelf_id', $stocktake->shelf_id))
            ->whereNotIn('id', $existingCopyIds)
            ->orderBy('inventory_number')
            ->get();

        $copyOptions = $availableCopies->map(fn (BookCopy $copy) => [
            'id' => $copy->id,
            'label' => trim(implode(' · ', array_filter([
                $copy->inventory_number,
                $copy->book?->title,
                $copy->barcode,
            ]))),
            'inventory_number' => $copy->inventory_number,
            'barcode' => $copy->barcode,
            'book' => $copy->book?->title ?: '-',
            'shelf' => $copy->shelf?->code ?: '-',
            'expected_location' => $copy->location?->value,
            'expected_location_label' => $copy->location?->label() ?: '-',
            'expected_condition' => $copy->condition?->value,
            'expected_condition_label' => $copy->condition?->label() ?: '-',
        ])->values()->all();

        return view('modules.stocktakes.show', array_merge($this->shellData(), [
            'stocktake' => $stocktake,
            'items' => $items,
            'totalItems' => $totalItems,
            'matchedItems' => $matched,
            'uncheckedItems' => $unchecked,
            'discrepancyItems' => $totalItems - $matched - $unchecked,
            'canEditItems' => $stocktake->status->isEditable(),
            'copyOptions' => $copyOptions,
            'locations' => collect(CopyLocation::cases())->map(fn (CopyLocation $location) => [
                'value' => $location->value,
                'label' => $location->label(),
            ])->values()->all(),
            'conditions' => collect(CopyCondition::cases())->map(fn (CopyCondition $condition) => [
                'value' => $condition->value,
                'label' => $condition->label(),
            ])->values()->all(),
        ]));
    }

    public function edit(Stocktake $stocktake)
    {
        return view('modules.stocktakes.edit', array_merge($this->shellData(), $this->formData(), [
            'stocktake' => $stocktake,
        ]));
    }

    public function update(Request $request, Stocktake $stocktake)
    {
        $data = $this->validated($request);
        $status = StocktakeStatus::from($data['status']);

        if ($stocktake->status === StocktakeStatus::Selesai && $status !== StocktakeStatus::Selesai) {
            return back()
                ->withErrors(['status' => 'Stok opname yang sudah selesai tidak dapat dibuka kembali.'])
                ->withInput();
        }

        if ($stocktake->status === StocktakeStatus::Dibatalkan && $status !== StocktakeStatus::Dibatalkan) {
            return back()
                ->withErrors(['status' => 'Stok opname yang sudah dibatalkan tidak dapat diaktifkan kembali.'])
                ->withInput();
        }

        if ($status === StocktakeStatus::Draft) {
            $data['started_at'] = null;
            $data['finished_at'] = null;
        } else {
            $data['started_at'] = $stocktake->started_at ?? now();
            $data['finished_at'] = $status === StocktakeStatus::Selesai
                ? ($stocktake->finished_at ?? now())
                : null;
        }

        $stocktake->update($data);

        return redirect()
            ->route('stocktakes.show', $stocktake)
            ->with('success', 'Sesi stok opname berhasil diperbarui.');
    }

    public function destroy(Stocktake $stocktake)
    {
        if (! in_array($stocktake->status, [StocktakeStatus::Draft, StocktakeStatus::Dibatalkan], true)) {
            return redirect()
                ->route('stocktakes.index')
                ->with('error', 'Stok opname yang sedang berlangsung atau sudah selesai tidak dapat dihapus.');
        }

        DB::transaction(function () use ($stocktake) {
            $stocktake->items()->delete();
            $stocktake->delete();
        });

        return redirect()
            ->route('stocktakes.index')
            ->with('success', 'Sesi stok opname berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'shelf_id' => ['nullable', 'uuid', 'exists:shelves,id'],
            'status' => ['required', Rule::enum(StocktakeStatus::class)],
            'created_by' => ['required', 'uuid', 'exists:users,id'],
            'note' => ['nullable', 'string', 'max:5000'],
        ], [
            'title.required' => 'Nama sesi wajib diisi.',
            'title.max' => 'Nama sesi maksimal 150 karakter.',
            'shelf_id.exists' => 'Rak tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
            'created_by.required' => 'Petugas wajib dipilih.',
            'created_by.exists' => 'Petugas tidak ditemukan.',
        ]);

        foreach (['shelf_id', 'note'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function nextNumber(): string
    {
        $prefix = 'SO-'.now()->format('Ym').'-';
        $sequence = Stocktake::where('code', 'like', $prefix.'%')->count();

        do {
            $sequence++;
            $number = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        } while (Stocktake::where('code', $number)->exists());

        return $number;
    }
}
