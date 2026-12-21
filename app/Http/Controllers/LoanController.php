<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\LoanStatus;
use App\Enums\MovementType;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Member;
use App\Models\User;
use App\Support\ModuleMenu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LoanController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'loans',
        ];
    }

    private function formData(): array
    {
        return [
            'members' => Member::query()->with('memberType:id,name,borrow_days')->orderBy('name')->get(['id', 'name', 'member_no', 'member_type_id']),
            'users' => User::query()->orderBy('name')->get(['id', 'name']),
            'statuses' => LoanStatus::cases(),
            'types' => ['reguler' => 'Reguler', 'paket_kelas' => 'Paket Kelas'],
        ];
    }

    public function index()
    {
        $loans = Loan::query()
            ->with(['member:id,name,member_no', 'user:id,name'])
            ->withCount('items')
            ->orderByDesc('loan_date')
            ->orderByDesc('created_at')
            ->get();

        $rows = $loans->map(function (Loan $loan) {
            $status = $loan->status;

            return [
                'id' => $loan->id,
                'loan_no' => $loan->loan_no,
                'member' => $loan->member?->name ?? '-',
                'member_no' => $loan->member?->member_no ?? '',
                'officer' => $loan->user?->name ?? '-',
                'loan_date' => $loan->loan_date?->translatedFormat('d M Y') ?? '-',
                'loan_date_iso' => $loan->loan_date?->toDateString() ?? '',
                'loan_type' => $loan->loan_type === 'paket_kelas' ? 'Paket Kelas' : 'Reguler',
                'status_label' => $status?->label() ?? '-',
                'status_value' => $status?->value ?? '',
                'status_class' => match ($status) {
                    LoanStatus::Dipinjam => 'bg-[#eef4ff] text-[#3056a0]',
                    LoanStatus::Dikembalikan => 'bg-[#e9f7ee] text-[#1e7a3d]',
                    LoanStatus::Terlambat => 'bg-[#fdf2f1] text-[#c0392b]',
                    LoanStatus::Hilang => 'bg-[#f2f2f2] text-[#606060]',
                    default => 'bg-[#f2f2f2] text-[#606060]',
                },
                'items_count' => (int) $loan->items_count,
                'notes' => $loan->notes ?: '-',
                'show_url' => route('loans.show', $loan),
                'edit_url' => route('loans.edit', $loan),
                'delete_url' => route('loans.destroy', $loan),
                'search' => mb_strtolower(implode(' ', array_filter([
                    $loan->loan_no,
                    $loan->member?->name,
                    $loan->member?->member_no,
                    $loan->user?->name,
                    $loan->loan_type,
                    $status?->label(),
                    $loan->notes,
                ]))),
            ];
        })->values()->all();

        return view('modules.loans.index', array_merge($this->shellData(), [
            'rows' => $rows,
            'total' => count($rows),
            'statuses' => LoanStatus::cases(),
        ]));
    }

    public function create()
    {
        return view('modules.loans.create', array_merge($this->shellData(), $this->formData(), [
            'loan' => new Loan([
                'loan_no' => $this->nextNumber(),
                'loan_date' => now()->toDateString(),
                'loan_type' => 'reguler',
                'status' => LoanStatus::Dipinjam,
                'user_id' => auth()->id(),
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['loan_no'] = $this->nextNumber();
        $data['user_id'] = auth()->id();
        $data['status'] = LoanStatus::Dipinjam->value;
        $loan = Loan::create($data);

        return redirect()->route('loans.show', $loan)->with('success', 'Peminjaman berhasil dibuat. Silakan tambah buku yang dipinjam.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['member.memberType', 'user', 'items.bookCopy.book', 'items.bookCopy.shelf', 'items.returnedBy', 'items.fine']);

        $borrowedCopyIds = LoanItem::query()
            ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
            ->pluck('book_copy_id')
            ->all();

        $availableCopies = BookCopy::query()
            ->with(['book:id,title,author,isbn', 'shelf:id,code,name'])
            ->whereHas('book')
            ->where('location', CopyLocation::DiRak)
            ->whereNotIn('id', $borrowedCopyIds)
            ->orderBy('inventory_number')
            ->get(['id', 'book_id', 'shelf_id', 'inventory_number', 'barcode', 'qr_token']);

        $defaultDueDate = now()->addDays((int) ($loan->member?->memberType?->borrow_days ?? 7))->toDateString();

        return view('modules.loans.show', array_merge($this->shellData(), [
            'loan' => $loan,
            'items' => $loan->items,
            'availableCopies' => $availableCopies,
            'defaultDueDate' => $defaultDueDate,
            'finePerDay' => (float) ($loan->member?->memberType?->fine_per_day ?? 0),
            'conditions' => CopyCondition::cases(),
            'today' => now()->toDateString(),
        ]));
    }

    public function edit(Loan $loan)
    {
        $loan->loadCount('items');

        return view('modules.loans.edit', array_merge($this->shellData(), $this->formData(), [
            'loan' => $loan,
        ]));
    }

    public function update(Request $request, Loan $loan)
    {
        $loan->update($this->validated($request, $loan));

        return redirect()->route('loans.show', $loan)->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Loan $loan)
    {
        if ($loan->items()->exists()) {
            return redirect()->route('loans.index')->with('error', 'Peminjaman yang memiliki item tidak dapat dihapus.');
        }

        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    public function storeItem(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'book_copy_id' => ['required', 'uuid', Rule::exists('book_copies', 'id')->whereNull('deleted_at')],
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'book_copy_id.required' => 'Pilih buku/eksemplar yang dipinjam.',
            'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
        ]);

        $copy = BookCopy::query()->findOrFail($data['book_copy_id']);
        $alreadyBorrowed = LoanItem::query()
            ->where('book_copy_id', $copy->id)
            ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
            ->exists();
        if ($alreadyBorrowed || $copy->location === CopyLocation::Dipinjam) {
            return back()->withErrors(['book_copy_id' => 'Eksemplar ini sedang dipinjam.'])->withInput();
        }

        $alreadyInLoan = $loan->items()->where('book_copy_id', $copy->id)->exists();
        if ($alreadyInLoan) {
            return back()->withErrors(['book_copy_id' => 'Eksemplar ini sudah ada pada peminjaman ini.'])->withInput();
        }

        DB::transaction(function () use ($loan, $copy, $data) {
            $prevLocation = $copy->location?->value ?? CopyLocation::DiRak->value;
            $condValue = $copy->condition?->value;

            $loanItem = $loan->items()->create([
                'book_copy_id' => $copy->id,
                'due_date' => $data['due_date'],
                'due_date_original' => $data['due_date'],
                'status' => LoanStatus::Dipinjam,
                'notes' => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
            ]);

            $copy->update(['location' => CopyLocation::Dipinjam]);

            BookMovement::create([
                'book_copy_id' => $copy->id,
                'user_id' => auth()->id(),
                'movement_type' => MovementType::Dipinjam,
                'from_location' => $prevLocation,
                'to_location' => CopyLocation::Dipinjam->value,
                'from_condition' => $condValue,
                'to_condition' => $condValue,
                'loan_item_id' => $loanItem->id,
                'notes' => 'Dipinjam oleh '.($loan->member?->name ?? '-').' ('.$loan->loan_no.')',
                'occurred_at' => now(),
                'created_at' => now(),
            ]);

            if ($loan->status !== LoanStatus::Dipinjam) {
                $loan->update(['status' => LoanStatus::Dipinjam]);
            }
        });

        return redirect()->route('loans.show', $loan)->with('success', 'Buku berhasil ditambahkan ke peminjaman.');
    }

    public function destroyItem(Loan $loan, LoanItem $loanItem)
    {
        abort_unless($loanItem->loan_id === $loan->id, 404);

        if ($loanItem->status === LoanStatus::Dikembalikan) {
            return back()->withErrors(['item' => 'Item yang sudah dikembalikan tidak dapat dihapus.']);
        }

        DB::transaction(function () use ($loan, $loanItem) {
            $copy = $loanItem->bookCopy;
            $loanItem->delete();

            if ($copy) {
                $stillBorrowed = LoanItem::query()
                    ->where('book_copy_id', $copy->id)
                    ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
                    ->exists();
                if (! $stillBorrowed) {
                    $copy->update(['location' => CopyLocation::DiRak]);
                }
            }

            $this->syncLoanStatus($loan);
        });

        return redirect()->route('loans.show', $loan)->with('success', 'Item peminjaman berhasil dihapus.');
    }

    public function returnItems(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'loan_item_ids' => ['required', 'array', 'min:1'],
            'loan_item_ids.*' => ['required', 'uuid'],
            'returned_at' => ['required', 'date'],
            'return_condition' => ['required', Rule::enum(CopyCondition::class)],
            'adjust_note' => ['nullable', 'string', 'max:2000'],
            'fine_paid' => ['nullable', 'boolean'],
        ], [
            'loan_item_ids.required' => 'Pilih minimal satu buku yang akan dikembalikan.',
            'loan_item_ids.min' => 'Pilih minimal satu buku yang akan dikembalikan.',
            'returned_at.required' => 'Tanggal pengembalian wajib diisi.',
            'return_condition.required' => 'Kondisi pengembalian wajib dipilih.',
        ]);

        $loan->loadMissing('member.memberType');
        $finePerDay = (float) ($loan->member?->memberType?->fine_per_day ?? 0);
        $returnedAtDate = Carbon::parse($data['returned_at'])->startOfDay();
        $condition = CopyCondition::from($data['return_condition']);
        $finalStatus = $condition === CopyCondition::Hilang ? LoanStatus::Hilang : LoanStatus::Dikembalikan;
        $finePaid = (bool) ($data['fine_paid'] ?? false);

        $returnedCount = 0;
        $totalFine = 0.0;

        DB::transaction(function () use ($loan, $data, $returnedAtDate, $condition, $finalStatus, $finePerDay, $finePaid, &$returnedCount, &$totalFine) {
            $items = $loan->items()
                ->with('bookCopy')
                ->whereIn('id', $data['loan_item_ids'])
                ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
                ->lockForUpdate()
                ->get();

            foreach ($items as $item) {
                $lateDays = 0;
                if ($item->due_date && $returnedAtDate->gt($item->due_date->copy()->startOfDay())) {
                    $lateDays = (int) $item->due_date->copy()->startOfDay()->diffInDays($returnedAtDate);
                }

                $fineAmount = $lateDays > 0 && $finePerDay > 0 ? $lateDays * $finePerDay : 0.0;
                $totalFine += $fineAmount;
                $returnedCount++;

                $item->update([
                    'returned_at' => $returnedAtDate->toDateString(),
                    'returned_by' => auth()->id(),
                    'return_condition' => $condition->value,
                    'status' => $finalStatus,
                    'adjust_note' => ($data['adjust_note'] ?? '') !== ''
                        ? $data['adjust_note']
                        : ($lateDays > 0 ? 'Dikembalikan terlambat '.$lateDays.' hari.' : $item->adjust_note),
                ]);

                if ($item->bookCopy) {
                    $prevLocation = $item->bookCopy->location?->value ?? CopyLocation::Dipinjam->value;
                    $prevCondition = $item->bookCopy->condition?->value;
                    $newLocation = $condition === CopyCondition::Hilang ? CopyLocation::Hilang : CopyLocation::DiRak;

                    $item->bookCopy->update([
                        'condition' => $condition,
                        'location' => $newLocation,
                    ]);

                    BookMovement::create([
                        'book_copy_id' => $item->bookCopy->id,
                        'user_id' => auth()->id(),
                        'movement_type' => $condition === CopyCondition::Hilang ? MovementType::Hilang : MovementType::Dikembalikan,
                        'from_location' => $prevLocation,
                        'to_location' => $newLocation->value,
                        'from_condition' => $prevCondition,
                        'to_condition' => $condition->value,
                        'loan_item_id' => $item->id,
                        'notes' => 'Dikembalikan oleh '.($loan->member?->name ?? '-').' ('.$loan->loan_no.')',
                        'occurred_at' => $returnedAtDate,
                        'created_at' => now(),
                    ]);
                }

                if ($fineAmount > 0) {
                    Fine::updateOrCreate(
                        ['loan_item_id' => $item->id],
                        [
                            'late_days' => $lateDays,
                            'rate_applied' => $finePerDay,
                            'admin_fee' => 0,
                            'amount' => $fineAmount,
                            'due_date_ref' => $item->due_date,
                            'is_paid' => $finePaid,
                            'paid_at' => $finePaid ? now() : null,
                            'paid_to' => $finePaid ? auth()->id() : null,
                        ]
                    );
                }
            }

            if ($returnedCount > 0) {
                $this->syncLoanStatus($loan);
            }
        });

        if ($returnedCount === 0) {
            return back()->withErrors(['loan_item_ids' => 'Tidak ada item berstatus dipinjam yang dipilih.']);
        }

        $message = $returnedCount.' buku berhasil dikembalikan.';
        if ($totalFine > 0) {
            $formattedFine = number_format($totalFine, 0, ',', '.');
            $message .= ' Total denda: Rp '.$formattedFine.($finePaid ? ' (Lunas).' : ' (Belum dibayar).');
        }

        return redirect()->route('loans.show', $loan)->with('success', $message);
    }

    private function syncLoanStatus(Loan $loan): void
    {
        $items = $loan->items()->get(['status']);
        if ($items->isEmpty()) {
            return;
        }
        $statuses = $items->pluck('status')->map(fn ($s) => $s?->value);
        $newStatus = match (true) {
            $statuses->contains(LoanStatus::Hilang->value) => LoanStatus::Hilang,
            $statuses->contains(LoanStatus::Terlambat->value) => LoanStatus::Terlambat,
            $statuses->every(fn ($s) => $s === LoanStatus::Dikembalikan->value) => LoanStatus::Dikembalikan,
            default => LoanStatus::Dipinjam,
        };
        $loan->update(['status' => $newStatus]);
    }

    private function validated(Request $request, ?Loan $loan = null): array
    {
        $rules = [
            'member_id' => ['required', 'uuid', Rule::exists('members', 'id')->whereNull('deleted_at')],
            'loan_date' => ['required', 'date'],
            'loan_type' => ['required', 'string', Rule::in(['reguler', 'paket_kelas'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
        if ($loan) {
            $rules['user_id'] = ['required', 'uuid', 'exists:users,id'];
            $rules['status'] = ['required', Rule::enum(LoanStatus::class)];
        }

        $data = $request->validate($rules, [
            'member_id.required' => 'Anggota wajib dipilih.',
            'user_id.required' => 'Petugas wajib dipilih.',
            'loan_date.required' => 'Tanggal pinjam wajib diisi.',
            'loan_type.required' => 'Jenis pinjam wajib dipilih.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        if (($data['notes'] ?? '') === '') {
            $data['notes'] = null;
        }

        if ($loan && empty($data['user_id'])) {
            $data['user_id'] = auth()->id();
        }

        return $data;
    }

    private function nextNumber(): string
    {
        $prefix = 'LN-'.now()->format('Ym').'-';
        $sequence = Loan::where('loan_no', 'like', $prefix.'%')->count();
        do {
            $sequence++;
            $number = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        } while (Loan::where('loan_no', $number)->exists());

        return $number;
    }
}