<?php

namespace App\Http\Controllers;

use App\Enums\SanctionType;
use App\Models\Member;
use App\Models\MemberSanction;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberSanctionController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'member-sanctions',
        ];
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $sanctions = MemberSanction::query()
            ->with(['member', 'creator'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('reason', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%")
                        ->orWhereHas('member', function ($memberQuery) use ($search) {
                            $memberQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('member_no', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();

        return view('modules.member-sanctions.index', array_merge($this->shellData(), [
            'sanctions' => $sanctions,
            'total' => MemberSanction::count(),
            'search' => $search,
        ]));
    }

    public function create(Request $request)
    {
        return view('modules.member-sanctions.create', array_merge($this->shellData(), [
            'sanction' => new MemberSanction([
                'member_id' => $request->query('member'),
                'type' => SanctionType::Peringatan,
                'starts_at' => now(),
                'ends_at' => now()->addDays(7),
            ]),
            'members' => $this->members(),
            'types' => SanctionType::cases(),
        ]));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['created_by'] = $request->user()->id;

        MemberSanction::create($validated);

        return redirect()
            ->route('member-sanctions.index')
            ->with('success', 'Sanksi anggota berhasil disimpan.');
    }

    public function edit(MemberSanction $memberSanction)
    {
        return view('modules.member-sanctions.edit', array_merge($this->shellData(), [
            'sanction' => $memberSanction,
            'members' => $this->members(),
            'types' => SanctionType::cases(),
        ]));
    }

    public function update(Request $request, MemberSanction $memberSanction)
    {
        $validated = $this->validated($request);

        if (! empty($validated['revoked_at'])) {
            $validated['revoked_by'] = $memberSanction->revoked_by ?? $request->user()->id;
        } else {
            $validated['revoked_by'] = null;
            $validated['revoke_reason'] = null;
        }

        $memberSanction->update($validated);

        return redirect()
            ->route('member-sanctions.index')
            ->with('success', 'Sanksi anggota berhasil diperbarui.');
    }

    public function destroy(MemberSanction $memberSanction)
    {
        $memberSanction->delete();

        return redirect()
            ->route('member-sanctions.index')
            ->with('success', 'Sanksi anggota berhasil dihapus.');
    }

    private function members()
    {
        return Member::query()->orderBy('name')->get();
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'member_id' => ['required', Rule::exists(Member::class, 'id')],
            'type' => ['required', Rule::enum(SanctionType::class)],
            'reason' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'revoked_at' => ['nullable', 'date'],
            'revoke_reason' => ['nullable', 'string', 'max:255', 'required_with:revoked_at'],
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota tidak valid.',
            'type.required' => 'Jenis sanksi wajib dipilih.',
            'starts_at.required' => 'Tanggal mulai wajib diisi.',
            'ends_at.after_or_equal' => 'Tanggal berakhir harus setelah tanggal mulai.',
            'revoke_reason.required_with' => 'Alasan pencabutan wajib diisi.',
        ]);

        return $validated;
    }
}
