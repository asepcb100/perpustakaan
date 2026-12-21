<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;

class ProcurementRequestItemController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'procurement-request-items',
        ];
    }

    private function formData(): array
    {
        return [
            'requests' => ProcurementRequest::with('requester')->latest()->get(),
            'books' => Book::with('publisher')->orderBy('title')->get(['id', 'title', 'author', 'isbn', 'publisher_id']),
        ];
    }

    public function index()
    {
        $items = ProcurementRequestItem::query()
            ->with(['request', 'book'])
            ->latest()
            ->get();

        return view('modules.procurement-request-items.index', array_merge($this->shellData(), [
            'items' => $items,
            'total' => $items->count(),
            'requests' => ProcurementRequest::orderBy('number')->get(['id', 'number', 'title']),
        ]));
    }

    public function create(Request $request)
    {
        return view('modules.procurement-request-items.create', array_merge($this->shellData(), $this->formData(), [
            'item' => new ProcurementRequestItem([
                'request_id' => $request->query('request'),
                'qty_requested' => 1,
            ]),
        ]));
    }

    public function show(ProcurementRequestItem $procurementRequestItem)
    {
        $procurementRequestItem->load(['request.requester', 'book']);

        return view('modules.procurement-request-items.show', array_merge($this->shellData(), [
            'item' => $procurementRequestItem,
        ]));
    }

    public function store(Request $request)
    {
        ProcurementRequestItem::create($this->validated($request));

        return redirect()
            ->route('procurement-request-items.index')
            ->with('success', 'Item pengadaan berhasil disimpan.');
    }

    public function edit(ProcurementRequestItem $procurementRequestItem)
    {
        return view('modules.procurement-request-items.edit', array_merge($this->shellData(), $this->formData(), [
            'item' => $procurementRequestItem,
        ]));
    }

    public function update(Request $request, ProcurementRequestItem $procurementRequestItem)
    {
        $procurementRequestItem->update($this->validated($request));

        return redirect()
            ->route('procurement-request-items.index')
            ->with('success', 'Item pengadaan berhasil diperbarui.');
    }

    public function destroy(ProcurementRequestItem $procurementRequestItem)
    {
        $procurementRequestItem->delete();

        return redirect()
            ->route('procurement-request-items.index')
            ->with('success', 'Item pengadaan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'request_id' => ['required', 'uuid', 'exists:procurement_requests,id'],
            'book_id' => ['nullable', 'uuid', 'exists:books,id'],
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'qty_requested' => ['required', 'integer', 'min:1', 'max:100000'],
            'est_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        ], [
            'request_id.required' => 'Permintaan induk wajib dipilih.',
            'request_id.exists' => 'Permintaan induk tidak ditemukan.',
            'book_id.exists' => 'Buku tidak ditemukan.',
            'title.required' => 'Judul item wajib diisi.',
            'qty_requested.required' => 'Jumlah wajib diisi.',
            'qty_requested.integer' => 'Jumlah harus berupa angka bulat.',
            'qty_requested.min' => 'Jumlah minimal 1.',
            'est_price.numeric' => 'Estimasi harga harus berupa angka.',
        ]);

        foreach (['book_id', 'isbn', 'publisher', 'est_price'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }
}
