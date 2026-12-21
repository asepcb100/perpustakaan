<?php

namespace App\Http\Controllers;

use App\Models\LibraryHour;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LibraryHourController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'library-hours',
        ];
    }

    private function validationMessages(Request $request): array
    {
        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $day = $request->input('day_of_week');
        $dayLabel = is_numeric($day) ? ($dayNames[(int) $day] ?? $day) : $day;

        return [
            'day_of_week.required' => 'Hari wajib dipilih.',
            'day_of_week.integer' => 'Hari tidak valid.',
            'day_of_week.between' => 'Hari tidak valid.',
            'day_of_week.unique' => "Hari {$dayLabel} sudah ada di database.",
            'is_closed.boolean' => 'Status buka/tutup tidak valid.',
            'open_time.date_format' => 'Jam buka harus berformat HH:MM.',
            'close_time.date_format' => 'Jam tutup harus berformat HH:MM.',
        ];
    }

    public function index()
    {
        $libraryHours = LibraryHour::query()
            ->orderBy('day_of_week')
            ->get();

        return view('modules.library-hours.index', array_merge($this->shellData(), [
            'libraryHours' => $libraryHours,
            'total' => $libraryHours->count(),
        ]));
    }

    public function create()
    {
        return view('modules.library-hours.create', array_merge($this->shellData(), [
            'libraryHour' => new LibraryHour(),
        ]));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:0,6', 'unique:library_hours,day_of_week'],
            'is_closed' => ['nullable', 'boolean'],
            'open_time' => ['nullable', 'date_format:H:i'],
            'close_time' => ['nullable', 'date_format:H:i'],
        ], $this->validationMessages($request));

        LibraryHour::create($validated);

        return redirect()
            ->route('library-hours.index')
            ->with('success', 'Jam operasional berhasil disimpan.');
    }

    public function edit(LibraryHour $libraryHour)
    {
        return view('modules.library-hours.edit', array_merge($this->shellData(), [
            'libraryHour' => $libraryHour,
        ]));
    }

    public function update(Request $request, LibraryHour $libraryHour)
    {
        $validated = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:0,6', Rule::unique('library_hours', 'day_of_week')->ignore($libraryHour->id)],
            'is_closed' => ['nullable', 'boolean'],
            'open_time' => ['nullable', 'date_format:H:i'],
            'close_time' => ['nullable', 'date_format:H:i'],
        ], $this->validationMessages($request));

        $libraryHour->update($validated);

        return redirect()
            ->route('library-hours.index')
            ->with('success', 'Jam operasional berhasil diperbarui.');
    }

    public function destroy(LibraryHour $libraryHour)
    {
        $libraryHour->delete();

        return redirect()
            ->route('library-hours.index')
            ->with('success', 'Jam operasional berhasil dihapus.');
    }
}
