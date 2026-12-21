<?php

namespace App\Http\Controllers;

use App\Models\MemberType;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberTypeController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'member-types',
        ];
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $types = MemberType::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('modules.member-types.index', array_merge($this->shellData(), [
            'types' => $types,
            'total' => MemberType::count(),
            'search' => $search,
        ]));
    }

    public function create()
    {
        return view('modules.member-types.create', array_merge($this->shellData(), [
            'memberType' => new MemberType([
                'max_borrow' => 3,
                'borrow_days' => 7,
                'max_renewals' => 1,
                'fine_per_day' => 1000,
                'is_active' => true,
            ]),
        ]));
    }

    public function store(Request $request)
    {
        MemberType::create($this->validated($request));

        return redirect()
            ->route('member-types.index')
            ->with('success', 'Jenis anggota berhasil disimpan.');
    }

    public function edit(MemberType $memberType)
    {
        return view('modules.member-types.edit', array_merge($this->shellData(), [
            'memberType' => $memberType,
        ]));
    }

    public function update(Request $request, MemberType $memberType)
    {
        $memberType->update($this->validated($request, $memberType));

        return redirect()
            ->route('member-types.index')
            ->with('success', 'Jenis anggota berhasil diperbarui.');
    }

    public function destroy(MemberType $memberType)
    {
        if ($memberType->members()->exists()) {
            return redirect()
                ->route('member-types.index')
                ->with('error', 'Jenis anggota tidak dapat dihapus karena masih dipakai oleh anggota.');
        }

        $memberType->delete();

        return redirect()
            ->route('member-types.index')
            ->with('success', 'Jenis anggota berhasil dihapus.');
    }

    private function validated(Request $request, ?MemberType $memberType = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique(MemberType::class)->ignore($memberType?->id)],
            'max_borrow' => ['required', 'integer', 'min:0', 'max:999'],
            'borrow_days' => ['required', 'integer', 'min:1', 'max:365'],
            'max_renewals' => ['required', 'integer', 'min:0', 'max:99'],
            'fine_per_day' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'code.required' => 'Kode wajib diisi.',
            'code.unique' => 'Kode sudah digunakan.',
            'code.alpha_dash' => 'Kode hanya boleh huruf, angka, strip, dan garis bawah.',
            'max_borrow.required' => 'Maksimal pinjam wajib diisi.',
            'borrow_days.required' => 'Lama pinjam wajib diisi.',
            'max_renewals.required' => 'Maksimal perpanjangan wajib diisi.',
            'fine_per_day.required' => 'Denda per hari wajib diisi.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
