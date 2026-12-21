<?php

namespace App\Http\Controllers;

use App\Enums\VisitMethod;
use App\Models\Member;
use App\Models\Visit;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'visits',
        ];
    }

    public function index()
    {
        $visits = Visit::query()
            ->with(['member', 'recorder'])
            ->orderByDesc('visited_at')
            ->get();

        return view('modules.visits.index', array_merge($this->shellData(), [
            'visits' => $visits,
            'total' => $visits->count(),
        ]));
    }

    public function create()
    {
        return view('modules.visits.create', array_merge($this->shellData(), [
            'visit' => new Visit([
                'visitor_type' => 'anggota',
                'method' => VisitMethod::Manual,
                'visited_at' => now(),
            ]),
            'members' => Member::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'member_no', 'class_name']),
            'methods' => VisitMethod::cases(),
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $visitedAt = \Carbon\Carbon::parse($data['visited_at']);
        $member = !empty($data['member_id']) ? Member::find($data['member_id']) : null;

        Visit::create([
            'member_id' => $data['member_id'] ?: null,
            'visitor_name' => $data['visitor_name'] ?: $member?->name,
            'visitor_type' => $data['visitor_type'],
            'purpose' => $data['purpose'] ?: null,
            'class_name' => $data['class_name'] ?: $member?->class_name,
            'method' => $data['method'],
            'recorded_by' => $request->user()->id,
            'visited_at' => $visitedAt,
            'visit_date' => $visitedAt->toDateString(),
            'notes' => $data['notes'] ?: null,
        ]);

        return redirect()->route('visits.index')->with('success', 'Kunjungan berhasil dicatat.');
    }

    public function edit(Visit $visit)
    {
        return view('modules.visits.edit', array_merge($this->shellData(), [
            'visit' => $visit,
            'members' => Member::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'member_no', 'class_name']),
            'methods' => VisitMethod::cases(),
        ]));
    }

    public function update(Request $request, Visit $visit)
    {
        $data = $this->validated($request);

        $visitedAt = \Carbon\Carbon::parse($data['visited_at']);
        $member = !empty($data['member_id']) ? Member::find($data['member_id']) : null;

        $visit->update([
            'member_id' => $data['member_id'] ?: null,
            'visitor_name' => $data['visitor_name'] ?: $member?->name,
            'visitor_type' => $data['visitor_type'],
            'purpose' => $data['purpose'] ?: null,
            'class_name' => $data['class_name'] ?: $member?->class_name,
            'method' => $data['method'],
            'visited_at' => $visitedAt,
            'visit_date' => $visitedAt->toDateString(),
            'notes' => $data['notes'] ?: null,
        ]);

        return redirect()->route('visits.index')->with('success', 'Kunjungan berhasil diperbarui.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'member_id' => ['nullable', 'uuid', 'exists:members,id'],
            'visitor_name' => ['nullable', 'string', 'max:255'],
            'visitor_type' => ['required', 'string', Rule::in(['anggota', 'tamu', 'rombongan'])],
            'purpose' => ['nullable', 'string', 'max:255'],
            'class_name' => ['nullable', 'string', 'max:100'],
            'method' => ['required', Rule::enum(VisitMethod::class)],
            'visited_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'visitor_type.required' => 'Tipe pengunjung wajib dipilih.',
            'visited_at.required' => 'Waktu kunjungan wajib diisi.',
        ]);

        if ($data['visitor_type'] === 'anggota' && empty($data['member_id']) && empty($data['visitor_name'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['member_id' => 'Pilih anggota atau isi nama pengunjung.']);
        }
        if ($data['visitor_type'] !== 'anggota' && empty($data['visitor_name']) && empty($data['member_id'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['visitor_name' => 'Nama pengunjung wajib diisi.']);
        }

        return $data;
    }
}
