<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\MovementType;
use App\Enums\WriteOffStatus;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\BookWriteOff;
use App\Models\User;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookWriteOffController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'book-write-offs',
        ];
    }

    private function formData(): array
    {
        return [
            'users' => User::orderBy('name')->get(['id', 'name']),
            'statuses' => WriteOffStatus::cases(),
        ];
    }

    public function index()
    {
        $writeOffs = BookWriteOff::query()
            ->with(['proposer:id,name', 'approver:id,name'])
            ->withCount('items')
            ->withSum('items as items_value_sum', 'book_value')
            ->latest()
            ->get();

        $rows = $writeOffs->map(function (BookWriteOff $writeOff) {
            $status = $writeOff->status;
            $totalValue = (float) ($writeOff->items_value_sum ?? $writeOff->total_value ?? 0);

            return [
                'id' => $writeOff->id,
                'document_number' => $writeOff->document_number,
                'proposed_at' => $writeOff->proposed_at?->translatedFormat('d M Y') ?: '-',
                'proposed_at_value' => $writeOff->proposed_at?->format('Y-m-d') ?: '',
                'approved_at' => $writeOff->approved_at?->translatedFormat('d M Y') ?: '-',
                'reason' => $writeOff->reason ?: '-',
                'status' => $status->value,
                'status_label' => $status->label(),
                'status_class' => match ($status) {
                    WriteOffStatus::Draft => 'bg-[#f2f2f2] text-[#606060]',
                    WriteOffStatus::Diajukan => 'bg-[#E8EEFB] text-[#2f5fb3]',
                    WriteOffStatus::Disetujui => 'bg-[#E7F5F0] text-[#23866F]',
                    WriteOffStatus::Ditolak => 'bg-[#fdf2f1] text-[#c0392b]',
                },
                'proposer' => $writeOff->proposer?->name ?: '-',
                'approver' => $writeOff->approver?->name ?: '-',
                'items_count' => (int) $writeOff->items_count,
                'total_value' => 'Rp '.number_format($totalValue, 0, ',', '.'),
                'total_value_value' => $totalValue,
                'can_delete' => in_array($status, [WriteOffStatus::Draft, WriteOffStatus::Ditolak], true),
                'show_url' => route('book-write-offs.show', $writeOff),
                'edit_url' => route('book-write-offs.edit', $writeOff),
                'delete_url' => route('book-write-offs.destroy', $writeOff),
                'search' => mb_strtolower(implode(' ', array_filter([
                    $writeOff->document_number,
                    $writeOff->reason,
                    $writeOff->proposer?->name,
                    $writeOff->approver?->name,
                    $status->label(),
                    $writeOff->note,
                ]))),
            ];
        })->values()->all();

        $statusOptions = collect(WriteOffStatus::cases())->map(fn (WriteOffStatus $status) => [
            'value' => $status->value,
            'label' => $status->label(),
        ])->values()->all();

        return view('modules.book-write-offs.index', array_merge($this->shellData(), [
            'rows' => $rows,
            'statusOptions' => $statusOptions,
            'summary' => [
                'total' => $writeOffs->count(),
                'draft' => $writeOffs->where('status', WriteOffStatus::Draft)->count(),
                'approved' => $writeOffs->where('status', WriteOffStatus::Disetujui)->count(),
                'items' => $writeOffs->sum('items_count'),
            ],
        ]));
    }

    public function create()
    {
        return view('modules.book-write-offs.create', array_merge($this->shellData(), $this->formData(), [
            'writeOff' => new BookWriteOff([
                'document_number' => $this->nextNumber(),
                'proposed_at' => now()->toDateString(),
                'status' => WriteOffStatus::Draft,
                'proposed_by' => auth()->id(),
                'total_value' => 0,
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $status = WriteOffStatus::from($data['status']);
        $data['document_number'] = $this->nextNumber();
        $data['approved_at'] = $status === WriteOffStatus::Disetujui ? ($data['approved_at'] ?? now()->toDateString()) : null;
        $data['approved_by'] = $status === WriteOffStatus::Disetujui ? ($data['approved_by'] ?? auth()->id()) : null;
        $data['total_value'] = $data['total_value'] ?? 0;

        $writeOff = BookWriteOff::create($data);

        return redirect()->route('book-write-offs.show', $writeOff)->with('success', 'Dokumen penghapusan berhasil dibuat.');
    }

    public function show(BookWriteOff $bookWriteOff)
    {
        $bookWriteOff->load(['proposer', 'approver', 'items.bookCopy.book', 'items.bookCopy.shelf']);
        $items = $bookWriteOff->items->sortBy(fn ($item) => mb_strtolower($item->bookCopy?->book?->title ?? ''))->values();
        $bookWriteOff->setRelation('items', $items);
        $calculatedTotal = (float) $items->sum(fn ($item) => (float) ($item->book_value ?? 0));

        $existingCopyIds = $items->pluck('book_copy_id')->all();
        $copyOptions = BookCopy::query()
            ->with(['book:id,title', 'shelf:id,code'])
            ->whereNotIn('id', $existingCopyIds)
            ->orderBy('inventory_number')
            ->get()
            ->map(fn ($copy) => [
                'id' => $copy->id,
                'label' => trim(implode(' — ', array_filter([$copy->inventory_number, $copy->book?->title, $copy->barcode]))),
                'condition' => $copy->condition?->value,
                'condition_label' => $copy->condition?->label() ?: '-',
                'book_value' => $copy->purchase_price,
                'shelf' => $copy->shelf?->code ?: '-',
            ])->values()->all();

        return view('modules.book-write-offs.show', array_merge($this->shellData(), [
            'writeOff' => $bookWriteOff,
            'items' => $items,
            'calculatedTotal' => $calculatedTotal,
            'canEditItems' => $bookWriteOff->status->isEditable(),
            'copyOptions' => $copyOptions,
            'conditions' => collect(CopyCondition::cases())->map(fn ($condition) => [
                'value' => $condition->value,
                'label' => $condition->label(),
            ])->values()->all(),
        ]));
    }

    public function edit(BookWriteOff $bookWriteOff)
    {
        return view('modules.book-write-offs.edit', array_merge($this->shellData(), $this->formData(), [
            'writeOff' => $bookWriteOff,
        ]));
    }

    public function update(Request $request, BookWriteOff $bookWriteOff)
    {
        $data = $this->validated($request);
        $status = WriteOffStatus::from($data['status']);
        $oldStatus = $bookWriteOff->status;

        if ($oldStatus === WriteOffStatus::Disetujui && $status !== WriteOffStatus::Disetujui) {
            return back()->withErrors(['status' => 'Dokumen yang sudah disetujui tidak dapat dibuka kembali.'])->withInput();
        }

        $data['approved_at'] = $status === WriteOffStatus::Disetujui ? ($data['approved_at'] ?? $bookWriteOff->approved_at?->format('Y-m-d') ?? now()->toDateString()) : null;
        $data['approved_by'] = $status === WriteOffStatus::Disetujui ? ($data['approved_by'] ?? $bookWriteOff->approved_by ?? auth()->id()) : null;
        $data['total_value'] = $data['total_value'] ?? $bookWriteOff->total_value ?? 0;

        DB::transaction(function () use ($bookWriteOff, $data, $status, $oldStatus) {
            $bookWriteOff->update($data);

            if ($oldStatus !== WriteOffStatus::Disetujui && $status === WriteOffStatus::Disetujui) {
                $bookWriteOff->loadMissing('items.bookCopy');
                foreach ($bookWriteOff->items as $item) {
                    $copy = $item->bookCopy;
                    if (! $copy) {
                        continue;
                    }

                    $fromLocation = $copy->location?->value;
                    $fromCondition = $copy->condition?->value;
                    $copy->update([
                        'location' => CopyLocation::Dihapus,
                        'condition' => $item->condition ? CopyCondition::from($item->condition) : $copy->condition,
                    ]);

                    $alreadyLogged = BookMovement::query()
                        ->where('book_copy_id', $copy->id)
                        ->where('write_off_id', $bookWriteOff->id)
                        ->where('movement_type', MovementType::Dihapus)
                        ->exists();

                    if (! $alreadyLogged) {
                        BookMovement::create([
                            'book_copy_id' => $copy->id,
                            'user_id' => auth()->id(),
                            'movement_type' => MovementType::Dihapus,
                            'from_location' => $fromLocation,
                            'to_location' => CopyLocation::Dihapus->value,
                            'from_condition' => $fromCondition,
                            'to_condition' => $copy->condition?->value,
                            'write_off_id' => $bookWriteOff->id,
                            'notes' => 'Penghapusan disetujui ('.$bookWriteOff->document_number.').',
                            'occurred_at' => now(),
                            'created_at' => now(),
                        ]);
                    }
                }
            }
        });

        return redirect()->route('book-write-offs.show', $bookWriteOff)->with('success', 'Dokumen penghapusan berhasil diperbarui.');
    }

    public function destroy(BookWriteOff $bookWriteOff)
    {
        if (! in_array($bookWriteOff->status, [WriteOffStatus::Draft, WriteOffStatus::Ditolak], true)) {
            return redirect()->route('book-write-offs.index')->with('error', 'Dokumen penghapusan yang diajukan/disetujui tidak dapat dihapus.');
        }

        DB::transaction(function () use ($bookWriteOff) {
            $bookWriteOff->items()->delete();
            $bookWriteOff->delete();
        });

        return redirect()->route('book-write-offs.index')->with('success', 'Dokumen penghapusan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'proposed_at' => ['required', 'date'],
            'approved_at' => ['nullable', 'date'],
            'reason' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::enum(WriteOffStatus::class)],
            'proposed_by' => ['required', 'uuid', 'exists:users,id'],
            'approved_by' => ['nullable', 'uuid', 'exists:users,id'],
            'total_value' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'note' => ['nullable', 'string', 'max:5000'],
        ], [
            'proposed_at.required' => 'Tanggal pengajuan wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'proposed_by.required' => 'Pengusul wajib dipilih.',
            'total_value.numeric' => 'Nilai total harus berupa angka.',
        ]);

        foreach (['approved_at', 'reason', 'approved_by', 'total_value', 'note'] as $key) {
            if (($data[$key] ?? '') === '') {
                $data[$key] = null;
            }
        }

        if (($data['status'] ?? null) === WriteOffStatus::Disetujui->value && empty($data['approved_by'])) {
            $data['approved_by'] = auth()->id();
        }

        return $data;
    }

    private function nextNumber(): string
    {
        $prefix = 'WO-'.now()->format('Ym').'-';
        $sequence = BookWriteOff::where('document_number', 'like', $prefix.'%')->count();
        do {
            $sequence++;
            $number = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        } while (BookWriteOff::where('document_number', $number)->exists());

        return $number;
    }
}
