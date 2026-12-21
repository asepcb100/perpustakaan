<?php

namespace App\Http\Controllers;

use App\Enums\StructureRole;
use App\Models\SchoolStructure;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolStructureController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'school-structures',
        ];
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $structures = SchoolStructure::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%")
                        ->orWhere('position_label', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('modules.school-structures.index', array_merge($this->shellData(), [
            'structures' => $structures,
            'total' => SchoolStructure::count(),
            'search' => $search,
        ]));
    }

    public function create()
    {
        return view('modules.school-structures.create', array_merge($this->shellData(), [
            'schoolStructure' => new SchoolStructure(['is_active' => true, 'sort_order' => 0]),
            'roles' => StructureRole::cases(),
        ]));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        SchoolStructure::create($validated);

        return redirect()
            ->route('school-structures.index')
            ->with('success', 'Struktur pengelola berhasil disimpan.');
    }

    public function edit(SchoolStructure $schoolStructure)
    {
        return view('modules.school-structures.edit', array_merge($this->shellData(), [
            'schoolStructure' => $schoolStructure,
            'roles' => StructureRole::cases(),
        ]));
    }

    public function update(Request $request, SchoolStructure $schoolStructure)
    {
        $validated = $this->validated($request);
        $schoolStructure->update($validated);

        return redirect()
            ->route('school-structures.index')
            ->with('success', 'Struktur pengelola berhasil diperbarui.');
    }

    public function destroy(SchoolStructure $schoolStructure)
    {
        $schoolStructure->delete();

        return redirect()
            ->route('school-structures.index')
            ->with('success', 'Struktur pengelola berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'role' => ['required', Rule::enum(StructureRole::class)],
            'position_label' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'role.required' => 'Peran wajib dipilih.',
            'role.enum' => 'Peran tidak valid.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
