<?php

namespace App\Http\Controllers;

use App\Enums\CopyCondition;
use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LoanReturnController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'loan-returns',
        ];
    }

    public function index(Request $request)
    {
        $selectedItem = null;
        if ($request->filled('loan_item_id')) {
            $selectedItem = LoanItem::query()
                ->with(['loan.member:id,name,member_no', 'bookCopy.book:id,title', 'bookCopy.shelf:id,code'])
                ->find($request->string('loan_item_id')->toString());
        }

        $items = LoanItem::query()
            ->with(['loan.member:id,name,member_no', 'bookCopy.book:id,title', 'returnedBy:id,name'])
            ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
            ->orderBy('due_date')
            ->orderByDesc('created_at')
            ->get();

        $rows = $items->map(function (LoanItem $item) {
            $status = $item->status;
            $isOverdue = $item->due_date && $item->due_date->isPast();

            return [
                'id' => $item->id,
                'loan_no' => $item->loan?->loan_no ?? '-',
                'member' => $item->loan?->member?->name ?? '-',
                'member_no' => $item->loan?->member?->member_no ?? '',
                'book_title' => $item->bookCopy?->book?->title ?? '-',
                'inventory_number' => $item->bookCopy?->inventory_number ?? '-',
                'due_date' => $item->due_date?->translatedFormat('d M Y') ?? '-',
                'due_date_value' => $item->due_date?->toDateString() ?? '',
                'status_label' => $status?->label() ?? '-',
                'status_class' => $isOverdue || $status === LoanStatus::Terlambat ? 'bg-[#fdf2f1] text-[#c0392b]' : 'bg-[#eef4ff] text-[#3056a0]',
                'is_overdue' => $isOverdue,
                'select_url' => route('loan-returns.index', ['loan_item_id' => $item->id]),
                'search' => mb_strtolower(implode(' ', array_filter([
                    $item->loan?->loan_no,
                    $item->loan?->member?->name,
                    $item->loan?->member?->member_no,
                    $item->bookCopy?->book?->title,
                    $item->bookCopy?->inventory_number,
                ]))),
            ];
        })->values()->all();

        return view('modules.loan-returns.index', array_merge($this->shellData(), [
            'rows' => $rows,
            'total' => count($rows),
            'selectedItem' => $selectedItem,
            'conditions' => CopyCondition::cases(),
            'today' => now()->toDateString(),
        ]));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'loan_item_id' => ['required', 'uuid', 'exists:loan_items,id'],
            'returned_at' => ['required', 'date'],
            'return_condition' => ['required', Rule::enum(CopyCondition::class)],
            'adjust_note' => ['nullable', 'string', 'max:2000'],
        ], [
            'loan_item_id.required' => 'Pilih item peminjaman yang akan dikembalikan.',
            'returned_at.required' => 'Tanggal pengembalian wajib diisi.',
            'return_condition.required' => 'Kondisi pengembalian wajib dipilih.',
        ]);

        $item = LoanItem::query()->with(['loan', 'bookCopy'])->lockForUpdate()->findOrFail($data['loan_item_id']);
        if (! in_array($item->status?->value, [LoanStatus::Dipinjam->value, LoanStatus::Terlambat->value], true)) {
            return back()->withErrors(['loan_item_id' => 'Item ini sudah tidak berstatus dipinjam.'])->withInput();
        }

        $returnedAt = $data['returned_at'];
        $condition = CopyCondition::from($data['return_condition']);
        $isLate = $item->due_date && $returnedAt > $item->due_date->toDateString();
        $finalStatus = $condition === CopyCondition::Hilang ? LoanStatus::Hilang : LoanStatus::Dikembalikan;

        DB::transaction(function () use ($item, $returnedAt, $condition, $finalStatus, $isLate, $data) {
            $item->update([
                'returned_at' => $returnedAt,
                'returned_by' => auth()->id(),
                'return_condition' => $condition->value,
                'status' => $finalStatus,
                'adjust_note' => ($data['adjust_note'] ?? '') !== '' ? $data['adjust_note'] : ($isLate ? 'Dikembalikan terlambat.' : $item->adjust_note),
            ]);

            if ($item->bookCopy) {
                $item->bookCopy->update(['condition' => $condition]);
            }

            $loan = $item->loan;
            if ($loan) {
                $this->syncLoanStatus($loan);
            }
        });

        $message = $finalStatus === LoanStatus::Hilang
            ? 'Pengembalian dicatat sebagai hilang.'
            : ($isLate ? 'Pengembalian berhasil dicatat (terlambat).' : 'Pengembalian berhasil dicatat.');

        return redirect()->route('loan-returns.index')->with('success', $message);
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
}
