<?php

namespace App\Http\Controllers;

use App\Models\FundingSource;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FundingSourceController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'funding-sources',
        ];
    }

    public function index()
    {
        $fundingSources = FundingSource::query()
            ->withCount('bookCopies')
            ->orderBy('code')
            ->get();

        return view('modules.funding-sources.index', array_merge($this->shellData(), [
            'fundingSources' => $fundingSources,
            'total' => $fundingSources->count(),
            'totalActive' => $fundingSources->where('is_active', true)->count(),
        ]));
    }

    public function create()
    {
        return view('modules.funding-sources.create', array_merge($this->shellData(), [
            'fundingSource' => new FundingSource([
                'fiscal_year' => now()->year,
                'is_active' => true,
            ]),
        ]));
    }

    public function show(FundingSource $fundingSource)
    {
        $copies = $fundingSource->bookCopies()
            ->with(['book', 'shelf'])
            ->latest()
            ->get();

        $stats = [
            'total' => $copies->count(),
            'available' => $copies->filter(fn ($copy) => $copy->location === \App\Enums\CopyLocation::DiRak)->count(),
            'borrowed' => $copies->filter(fn ($copy) => $copy->location === \App\Enums\CopyLocation::Dipinjam)->count(),
            'value' => $copies->sum(fn ($copy) => (float) $copy->purchase_price),
        ];

        return view('modules.funding-sources.show', array_merge($this->shellData(), [
            'fundingSource' => $fundingSource,
            'copies' => $copies,
            'stats' => $stats,
        ]));
    }

    public function store(Request $request)
    {
        FundingSource::create($this->validated($request));

        return redirect()
            ->route('funding-sources.index')
            ->with('success', 'Sumber dana berhasil disimpan.');
    }

    public function edit(FundingSource $fundingSource)
    {
        return view('modules.funding-sources.edit', array_merge($this->shellData(), [
            'fundingSource' => $fundingSource,
        ]));
    }

    public function update(Request $request, FundingSource $fundingSource)
    {
        $fundingSource->update($this->validated($request, $fundingSource));

        return redirect()
            ->route('funding-sources.index')
            ->with('success', 'Sumber dana berhasil diperbarui.');
    }

    public function destroy(FundingSource $fundingSource)
    {
        if ($fundingSource->bookCopies()->exists()) {
            return redirect()
                ->route('funding-sources.index')
                ->with('error', 'Sumber dana tidak dapat dihapus karena masih dipakai oleh eksemplar.');
        }

        $fundingSource->delete();

        return redirect()
            ->route('funding-sources.index')
            ->with('success', 'Sumber dana berhasil dihapus.');
    }

    private function validated(Request $request, ?FundingSource $fundingSource = null): array
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:30', 'alpha_dash', Rule::unique(FundingSource::class)->ignore($fundingSource?->id)],
            'name' => ['required', 'string', 'max:255'],
            'fiscal_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['boolean'],
        ], [
            'code.unique' => 'Kode sumber dana sudah digunakan.',
            'code.alpha_dash' => 'Kode hanya boleh huruf, angka, strip, dan garis bawah.',
            'code.max' => 'Kode maksimal 30 karakter.',
            'name.required' => 'Nama sumber dana wajib diisi.',
            'fiscal_year.integer' => 'Tahun anggaran harus berupa angka.',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        foreach (['code', 'fiscal_year', 'description'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }
}
