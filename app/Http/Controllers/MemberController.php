<?php

namespace App\Http\Controllers;

use App\Enums\LoanStatus;
use App\Enums\MemberKind;
use App\Models\LoanItem;
use App\Models\Member;
use App\Models\MemberType;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'members',
        ];
    }

    public function index()
    {
        $view = request('view') === 'trash' ? 'trash' : 'active';

        $members = Member::query()
            ->when($view === 'trash', fn ($query) => $query->onlyTrashed())
            ->with('memberType')
            ->orderBy('name')
            ->get();

        return view('modules.members.index', array_merge($this->shellData(), [
            'members' => $members,
            'total' => $members->count(),
            'view' => $view,
            'activeCount' => Member::query()->count(),
            'trashedCount' => Member::onlyTrashed()->count(),
        ]));
    }

    public function show(Member $member)
    {
        $member->load('memberType');

        $stats = [
            'visits' => $member->visits()->count(),
            'loans' => $member->loans()->count(),
            'active' => $member->loans()
                ->whereIn('status', [LoanStatus::Dipinjam->value, LoanStatus::Terlambat->value])
                ->count(),
            'returns' => $this->returnedItemsQuery($member)->count(),
        ];

        $recentVisits = $member->visits()->with('recorder')->latest('visited_at')->limit(5)->get();
        $recentLoans = $member->loans()->with(['items.bookCopy.book', 'user'])->latest('loan_date')->limit(5)->get();

        return view('modules.members.show', array_merge($this->shellData(), [
            'member' => $member,
            'stats' => $stats,
            'recentVisits' => $recentVisits,
            'recentLoans' => $recentLoans,
        ]));
    }

    public function history(Member $member)
    {
        $member->load('memberType');

        $tab = request('tab', 'kunjungan');
        if (! in_array($tab, ['kunjungan', 'peminjaman', 'pengembalian'], true)) {
            $tab = 'kunjungan';
        }

        $visits = $loans = $returns = null;

        if ($tab === 'kunjungan') {
            $visits = $member->visits()->with('recorder')->latest('visited_at')->paginate(10)->appends(['tab' => $tab]);
        } elseif ($tab === 'peminjaman') {
            $loans = $member->loans()->with(['items.bookCopy.book', 'user'])->latest('loan_date')->paginate(10)->appends(['tab' => $tab]);
        } else {
            $returns = $this->returnedItemsQuery($member)
                ->with(['bookCopy.book', 'loan', 'returnedBy'])
                ->latest('returned_at')
                ->paginate(10)
                ->appends(['tab' => $tab]);
        }

        $totals = [
            'visits' => $member->visits()->count(),
            'loans' => $member->loans()->count(),
            'returns' => $this->returnedItemsQuery($member)->count(),
        ];

        return view('modules.members.history', array_merge($this->shellData(), [
            'member' => $member,
            'tab' => $tab,
            'visits' => $visits,
            'loans' => $loans,
            'returns' => $returns,
            'totals' => $totals,
        ]));
    }

    public function create()
    {
        return view('modules.members.create', array_merge($this->shellData(), [
            'member' => new Member([
                'kind' => MemberKind::Siswa,
                'is_active' => true,
                'is_group' => false,
                'membership_expires_at' => now()->addYear(),
                'member_no' => $this->suggestedMemberNo(),
                'barcode' => $this->suggestedBarcode(),
                'qr_token' => $this->generateQrToken(),
            ]),
            'memberTypes' => $this->memberTypes(),
            'kinds' => MemberKind::cases(),
        ]));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        if (empty($validated['barcode'])) {
            $validated['barcode'] = $this->suggestedBarcode();
        }

        if (empty($validated['qr_token'])) {
            $validated['qr_token'] = $this->generateQrToken();
        }

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('members', 'public');
        }

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil disimpan.');
    }

    public function edit(Member $member)
    {
        if (blank($member->barcode)) {
            $member->barcode = $this->suggestedBarcode();
        }

        if (blank($member->qr_token)) {
            $member->qr_token = $this->generateQrToken();
        }

        return view('modules.members.edit', array_merge($this->shellData(), [
            'member' => $member,
            'memberTypes' => $this->memberTypes(),
            'kinds' => MemberKind::cases(),
        ]));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $this->validated($request, $member);

        if (empty($validated['barcode'])) {
            $validated['barcode'] = $member->barcode ?: $this->suggestedBarcode();
        }

        if (empty($validated['qr_token'])) {
            $validated['qr_token'] = $member->qr_token ?: $this->generateQrToken();
        }

        if ($request->hasFile('photo')) {
            $this->deletePhoto($member);
            $validated['photo_path'] = $request->file('photo')->store('members', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($member);
            $validated['photo_path'] = null;
        }

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    public function restore(string $id)
    {
        $member = Member::withTrashed()->findOrFail($id);
        $member->restore();

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil dipulihkan.');
    }

    private function memberTypes()
    {
        return MemberType::query()->orderBy('name')->get();
    }

    private function suggestedMemberNo(): string
    {
        $sequence = Member::withTrashed()->count() + 1;

        return 'AG-'.now()->format('Y').'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    private function suggestedBarcode(): string
    {
        $sequence = Member::withTrashed()->count() + 1;

        do {
            $candidate = 'MBR-'.now()->format('Y').str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
            $sequence++;
        } while (Member::withTrashed()->where('barcode', $candidate)->exists());

        return $candidate;
    }

    private function generateQrToken(): string
    {
        do {
            $token = Str::random(32);
        } while (Member::withTrashed()->where('qr_token', $token)->exists());

        return $token;
    }

    private function deletePhoto(Member $member): void
    {
        if ($member->photo_path && Storage::disk('public')->exists($member->photo_path)) {
            Storage::disk('public')->delete($member->photo_path);
        }
    }

    private function returnedItemsQuery(Member $member)
    {
        return LoanItem::query()
            ->whereHas('loan', fn ($query) => $query->where('member_id', $member->id))
            ->whereNotNull('returned_at');
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        $validated = $request->validate([
            'member_type_id' => ['required', Rule::exists(MemberType::class, 'id')],
            'member_no' => ['required', 'string', 'max:50', Rule::unique(Member::class)->ignore($member?->id)],
            'name' => ['required', 'string', 'max:255'],
            'kind' => ['required', Rule::enum(MemberKind::class)],
            'nis_nip' => ['nullable', 'string', 'max:50'],
            'class_name' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'rfid_uid' => ['nullable', 'string', 'max:100', Rule::unique(Member::class)->ignore($member?->id)],
            'barcode' => ['nullable', 'string', 'max:100', Rule::unique(Member::class)->ignore($member?->id)],
            'qr_token' => ['nullable', 'string', 'max:100', Rule::unique(Member::class)->ignore($member?->id)],
            'membership_expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
            'is_group' => ['nullable', 'boolean'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'member_type_id.required' => 'Jenis anggota wajib dipilih.',
            'member_type_id.exists' => 'Jenis anggota tidak valid.',
            'member_no.required' => 'Nomor anggota wajib diisi.',
            'member_no.unique' => 'Nomor anggota sudah digunakan.',
            'name.required' => 'Nama wajib diisi.',
            'kind.required' => 'Kategori anggota wajib dipilih.',
            'rfid_uid.unique' => 'RFID sudah dipakai anggota lain.',
            'barcode.unique' => 'Barcode sudah dipakai anggota lain.',
            'qr_token.unique' => 'Token QR sudah dipakai anggota lain.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_group'] = $request->boolean('is_group');

        unset($validated['photo'], $validated['remove_photo']);

        return $validated;
    }
}
