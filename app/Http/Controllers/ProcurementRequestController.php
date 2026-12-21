<?php

namespace App\Http\Controllers;

use App\Enums\ProcurementStatus;
use App\Models\ProcurementRequest;
use App\Models\User;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProcurementRequestController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'procurement-requests',
        ];
    }

    private function formData(): array
    {
        return [
            'users' => User::orderBy('name')->get(),
            'statuses' => ProcurementStatus::cases(),
        ];
    }

    public function index()
    {
        $requests = ProcurementRequest::query()
            ->with(['requester'])
            ->withCount('items')
            ->latest()
            ->get();

        return view('modules.procurement-requests.index', array_merge($this->shellData(), [
            'requests' => $requests,
            'total' => $requests->count(),
            'statuses' => ProcurementStatus::cases(),
        ]));
    }

    public function create(Request $request)
    {
        return view('modules.procurement-requests.create', array_merge($this->shellData(), $this->formData(), [
            'procurementRequest' => new ProcurementRequest([
                'number' => $this->nextNumber(),
                'status' => ProcurementStatus::Draft,
                'requested_by' => $request->user()->id,
            ]),
        ]));
    }

    public function show(ProcurementRequest $procurementRequest)
    {
        $procurementRequest->load(['requester', 'approver', 'items']);

        return view('modules.procurement-requests.show', array_merge($this->shellData(), [
            'procurementRequest' => $procurementRequest,
        ]));
    }

    public function print(ProcurementRequest $procurementRequest)
    {
        $procurementRequest->load(['requester', 'approver', 'items']);

        return view('modules.procurement-requests.print', array_merge($this->shellData(), [
            'procurementRequest' => $procurementRequest,
        ]));
    }

    public function printDocument(ProcurementRequest $procurementRequest)
    {
        $procurementRequest->load(['requester', 'approver', 'items']);

        return view('modules.procurement-requests.print-document', [
            'procurementRequest' => $procurementRequest,
            'school' => \App\Models\SchoolProfile::query()->first(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['number'] = $this->nextNumber();

        ProcurementRequest::create($data);

        return redirect()
            ->route('procurement-requests.index')
            ->with('success', 'Permintaan pengadaan berhasil disimpan.');
    }

    public function edit(ProcurementRequest $procurementRequest)
    {
        $procurementRequest->load('approver');

        return view('modules.procurement-requests.edit', array_merge($this->shellData(), $this->formData(), [
            'procurementRequest' => $procurementRequest,
        ]));
    }

    public function update(Request $request, ProcurementRequest $procurementRequest)
    {
        $procurementRequest->update($this->validated($request, $procurementRequest));

        return redirect()
            ->route('procurement-requests.index')
            ->with('success', 'Permintaan pengadaan berhasil diperbarui.');
    }

    public function destroy(ProcurementRequest $procurementRequest)
    {
        if ($procurementRequest->items()->exists()) {
            return redirect()
                ->route('procurement-requests.index')
                ->with('error', 'Permintaan tidak dapat dihapus karena masih memiliki item.');
        }

        $procurementRequest->delete();

        return redirect()
            ->route('procurement-requests.index')
            ->with('success', 'Permintaan pengadaan berhasil dihapus.');
    }

    private function validated(Request $request, ?ProcurementRequest $procurementRequest = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'target_group' => ['nullable', 'string', 'max:255'],
            'needed_by' => ['nullable', 'date'],
            'requested_by' => ['required', 'uuid', 'exists:users,id'],
            'status' => ['required', Rule::enum(ProcurementStatus::class)],
            'closed_reason' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:5000'],
        ], [
            'title.required' => 'Judul permintaan wajib diisi.',
            'needed_by.date' => 'Tanggal dibutuhkan tidak valid.',
            'requested_by.required' => 'Pemohon wajib dipilih.',
            'requested_by.exists' => 'Pemohon tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $status = ProcurementStatus::from($data['status']);

        if ($status === ProcurementStatus::Disetujui) {
            if (! $procurementRequest || $procurementRequest->status !== ProcurementStatus::Disetujui) {
                $data['approved_by'] = $request->user()->id;
                $data['approved_at'] = now();
            } else {
                $data['approved_by'] = $procurementRequest->approved_by;
                $data['approved_at'] = $procurementRequest->approved_at;
            }
        } else {
            $data['approved_by'] = null;
            $data['approved_at'] = null;
        }

        $closingStatuses = [ProcurementStatus::Ditolak, ProcurementStatus::Dibatalkan, ProcurementStatus::Ditutup];

        if (! in_array($status, $closingStatuses, true)) {
            $data['closed_reason'] = null;
        }

        foreach (['target_group', 'needed_by', 'closed_reason', 'note'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    private function nextNumber(): string
    {
        $prefix = 'PR-'.now()->format('Ym').'-';
        $sequence = ProcurementRequest::where('number', 'like', $prefix.'%')->count();

        do {
            $sequence++;
            $number = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        } while (ProcurementRequest::where('number', $number)->exists());

        return $number;
    }
}
