<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Support\ModuleMenu;

class FineController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'fines',
        ];
    }

    public function index()
    {
        $fines = Fine::query()
            ->with(['loanItem.loan.member', 'loanItem.bookCopy.book', 'paidTo'])
            ->orderByDesc('created_at')
            ->get();

        return view('modules.fines.index', array_merge($this->shellData(), [
            'fines' => $fines,
            'total' => $fines->count(),
        ]));
    }
}
