<?php

namespace App\Http\Controllers;

use App\Models\LoanItem;
use App\Support\ModuleMenu;

class LoanItemController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'loan-items',
        ];
    }

    public function index()
    {
        $loanItems = LoanItem::query()
            ->with(['loan.member', 'bookCopy.book', 'returnedBy', 'fine'])
            ->orderByDesc('created_at')
            ->get();

        return view('modules.loan-items.index', array_merge($this->shellData(), [
            'loanItems' => $loanItems,
            'total' => $loanItems->count(),
        ]));
    }
}
