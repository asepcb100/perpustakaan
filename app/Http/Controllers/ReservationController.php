<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Support\ModuleMenu;

class ReservationController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'reservations',
        ];
    }

    public function index()
    {
        $reservations = Reservation::query()
            ->with(['book', 'member', 'bookCopy'])
            ->orderByDesc('queued_at')
            ->get();

        return view('modules.reservations.index', array_merge($this->shellData(), [
            'reservations' => $reservations,
            'total' => $reservations->count(),
        ]));
    }
}
