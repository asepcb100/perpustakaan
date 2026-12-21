<?php

namespace App\Http\Controllers;

use App\Enums\LoanStatus;
use App\Enums\MovementType;
use App\Models\BookMovement;
use App\Models\LoanItem;
use App\Support\ModuleMenu;

class BookMovementController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'book-movements',
        ];
    }

    public function index()
    {
        $movements = BookMovement::query()
            ->with([
                'bookCopy' => fn ($q) => $q->withTrashed()->with([
                    'book' => fn ($q2) => $q2->withTrashed()->select('id', 'title'),
                    'shelf:id,code',
                ]),
                'user:id,name',
            ])
            ->latest('occurred_at')
            ->latest('id')
            ->get();

        $movementLoanKeys = [];
        $rows = collect();

        foreach ($movements as $movement) {
            $copy = $movement->bookCopy;
            $type = $movement->movement_type;
            $typeValue = $type?->value ?? '';

            if ($movement->loan_item_id && $typeValue !== '') {
                $movementLoanKeys[$movement->loan_item_id.'|'.$typeValue] = true;
            }

            $typeClass = match ($type) {
                MovementType::Masuk => 'bg-[#E7F5F0] text-[#23866F]',
                MovementType::Dipinjam => 'bg-[#E8EEFB] text-[#2f5fb3]',
                MovementType::Dikembalikan, MovementType::KembaliKeRak => 'bg-[#e9f7ee] text-[#1e7a3d]',
                MovementType::Perpanjangan => 'bg-[#eef4ff] text-[#3056a0]',
                MovementType::Rusak, MovementType::Perbaikan => 'bg-[#FEF3D6] text-[#8a5a10]',
                MovementType::Hilang, MovementType::Dihapus, MovementType::UsulanHapus => 'bg-[#fdf2f1] text-[#c0392b]',
                default => 'bg-[#f2f2f2] text-[#606060]',
            };

            $fromLoc = $movement->from_location ? str($movement->from_location)->replace('_', ' ')->title()->toString() : '-';
            $toLoc = $movement->to_location ? str($movement->to_location)->replace('_', ' ')->title()->toString() : '-';

            $rows->push([
                'id' => 'mv-'.$movement->id,
                'occurred_at' => $movement->occurred_at?->translatedFormat('d M Y H.i') ?: '-',
                'occurred_at_value' => $movement->occurred_at?->format('Y-m-d H:i:s') ?: '',
                'inventory_number' => $copy?->inventory_number ?: '-',
                'book_title' => $copy?->book?->title ?: '-',
                'book_url' => $copy?->book ? route('books.show', $copy->book) : null,
                'copy' => trim(implode(' — ', array_filter([$copy?->inventory_number, $copy?->book?->title]))),
                'type' => $type ? str($typeValue)->replace('_', ' ')->title()->toString() : '-',
                'type_value' => $typeValue,
                'type_class' => $typeClass,
                'from_to' => $fromLoc.' → '.$toLoc,
                'condition' => collect([
                    $movement->from_condition ? ucfirst($movement->from_condition) : '-',
                    $movement->to_condition ? ucfirst($movement->to_condition) : '-',
                ])->implode(' ? '),
                'user' => $movement->user?->name ?: '-',
                'notes' => $movement->notes ?: '-',
                'show_url' => route('book-movements.show', $movement),
                'search' => mb_strtolower(implode(' ', array_filter([
                    $copy?->inventory_number,
                    $copy?->barcode,
                    $copy?->qr_token,
                    $copy?->book?->title,
                    $typeValue,
                    $movement->user?->name,
                    $movement->notes,
                ]))),
            ]);
        }

        // Sertakan transaksi pinjam/kembali yang sudah ada sebelum pencatatan BookMovement otomatis aktif
        $loanItems = LoanItem::query()
            ->with([
                'bookCopy' => fn ($q) => $q->withTrashed()->with(['book' => fn ($q2) => $q2->withTrashed()->select('id', 'title')]),
                'loan.member:id,name,member_no',
                'loan.user:id,name',
                'returnedBy:id,name',
            ])
            ->latest('created_at')
            ->get();

        foreach ($loanItems as $item) {
            $copy = $item->bookCopy;
            $memberName = $item->loan?->member?->name ?? '-';
            $loanNo = $item->loan?->loan_no ?? '';
            $inv = $copy?->inventory_number ?: '-';
            $bookTitle = $copy?->book?->title ?: '-';
            $bookUrl = $copy?->book ? route('books.show', $copy->book) : null;

            if (! isset($movementLoanKeys[$item->id.'|dipinjam'])) {
                $dt = $item->created_at ?? $item->loan?->loan_date;
                $note = 'Dipinjam oleh '.$memberName.($loanNo ? ' ('.$loanNo.')' : '');
                $rows->push([
                    'id' => 'loan-'.$item->id,
                    'occurred_at' => $dt?->translatedFormat('d M Y H.i') ?: '-',
                    'occurred_at_value' => $dt?->format('Y-m-d H:i:s') ?: '',
                    'inventory_number' => $inv,
                    'book_title' => $bookTitle,
                    'book_url' => $bookUrl,
                    'copy' => trim(implode(' — ', array_filter([$inv, $bookTitle]))),
                    'type' => 'Dipinjam',
                    'type_value' => MovementType::Dipinjam->value,
                    'type_class' => 'bg-[#E8EEFB] text-[#2f5fb3]',
                    'from_to' => 'Di Rak → Dipinjam',
                    'condition' => '-',
                    'user' => $item->loan?->user?->name ?: '-',
                    'notes' => $note,
                    'show_url' => $item->loan_id ? route('loans.show', $item->loan_id) : ($bookUrl ?: '#'),
                    'search' => mb_strtolower(implode(' ', array_filter([$inv, $copy?->barcode, $copy?->qr_token, $bookTitle, 'dipinjam', $memberName, $loanNo, $item->loan?->user?->name]))),
                ]);
            }

            if ($item->returned_at && ! isset($movementLoanKeys[$item->id.'|dikembalikan']) && ! isset($movementLoanKeys[$item->id.'|hilang'])) {
                $isLost = $item->status === LoanStatus::Hilang;
                $typeEnum = $isLost ? MovementType::Hilang : MovementType::Dikembalikan;
                $typeLabel = $isLost ? 'Hilang' : 'Dikembalikan';
                $typeClass = $isLost ? 'bg-[#fdf2f1] text-[#c0392b]' : 'bg-[#e9f7ee] text-[#1e7a3d]';
                $note = 'Dikembalikan oleh '.$memberName.($loanNo ? ' ('.$loanNo.')' : '');
                $rows->push([
                    'id' => 'ret-'.$item->id,
                    'occurred_at' => $item->returned_at->translatedFormat('d M Y'),
                    'occurred_at_value' => $item->returned_at->format('Y-m-d 23:59:59'),
                    'inventory_number' => $inv,
                    'book_title' => $bookTitle,
                    'book_url' => $bookUrl,
                    'copy' => trim(implode(' — ', array_filter([$inv, $bookTitle]))),
                    'type' => $typeLabel,
                    'type_value' => $typeEnum->value,
                    'type_class' => $typeClass,
                    'from_to' => 'Dipinjam → '.($isLost ? 'Hilang' : 'Di Rak'),
                    'condition' => $item->return_condition ? ucfirst($item->return_condition) : '-',
                    'user' => $item->returnedBy?->name ?: '-',
                    'notes' => $note,
                    'show_url' => $item->loan_id ? route('loans.show', $item->loan_id) : ($bookUrl ?: '#'),
                    'search' => mb_strtolower(implode(' ', array_filter([$inv, $copy?->barcode, $copy?->qr_token, $bookTitle, $typeEnum->value, $memberName, $loanNo, $item->returnedBy?->name]))),
                ]);
            }
        }

        $sortedRows = $rows->sortByDesc('occurred_at_value')->values();

        $movementTypes = collect(MovementType::cases())->map(fn ($type) => [
            'value' => $type->value,
            'label' => str($type->value)->replace('_', ' ')->title()->toString(),
        ])->values();

        $stats = [
            'total' => $sortedRows->count(),
            'in' => $sortedRows->where('type_value', MovementType::Masuk->value)->count(),
            'loan' => $sortedRows->where('type_value', MovementType::Dipinjam->value)->count(),
            'return' => $sortedRows->whereIn('type_value', [MovementType::Dikembalikan->value, MovementType::KembaliKeRak->value])->count(),
        ];

        return view('modules.book-movements.index', array_merge($this->shellData(), [
            'rows' => $sortedRows->all(),
            'total' => $sortedRows->count(),
            'stats' => $stats,
            'movementTypes' => $movementTypes,
        ]));
    }

    public function show(BookMovement $bookMovement)
    {
        $bookMovement->load(['bookCopy.book', 'bookCopy.shelf', 'user', 'loanItem.loan']);

        return view('modules.book-movements.show', array_merge($this->shellData(), [
            'movement' => $bookMovement,
        ]));
    }
}
