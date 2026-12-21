<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HolidayController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'holidays',
        ];
    }

    public function index()
    {
        $holidays = Holiday::query()
            ->orderBy('date')
            ->get();

        return view('modules.holidays.index', array_merge($this->shellData(), [
            'holidays' => $holidays,
            'total' => $holidays->count(),
        ]));
    }

    public function create()
    {
        return view('modules.holidays.create', array_merge($this->shellData(), [
            'holiday' => new Holiday(),
        ]));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'unique:holidays,date'],
            'name' => ['required', 'string', 'max:255'],
            'is_recurring' => ['nullable', 'boolean'],
        ]);

        Holiday::create($validated);

        return redirect()
            ->route('holidays.index')
            ->with('success', 'Hari libur berhasil disimpan.');
    }

    public function edit(Holiday $holiday)
    {
        return view('modules.holidays.edit', array_merge($this->shellData(), [
            'holiday' => $holiday,
        ]));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $validated = $request->validate([
            'date' => ['required', 'date', Rule::unique('holidays', 'date')->ignore($holiday->id)],
            'name' => ['required', 'string', 'max:255'],
            'is_recurring' => ['nullable', 'boolean'],
        ]);

        $holiday->update($validated);

        return redirect()
            ->route('holidays.index')
            ->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();

        return redirect()
            ->route('holidays.index')
            ->with('success', 'Hari libur berhasil dihapus.');
    }
}
