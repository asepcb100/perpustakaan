<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberApprovalController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'member-approvals',
        ];
    }

    public function index()
    {
        $members = Member::query()
            ->where('status', Member::STATUS_PENDING)
            ->latest()
            ->paginate(20);

        return view('admin.member-approvals.index', array_merge($this->shellData(), [
            'members' => $members,
            'total' => $members->total(),
        ]));
    }

    public function approve(Member $member)
    {
        $member->update([
            'status' => Member::STATUS_ACTIVE,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_note' => null,
        ]);

        return back()->with('status', 'Anggota disetujui.');
    }

    public function reject(Request $request, Member $member)
    {
        $request->validate([
            'rejection_note' => ['required', 'string', 'max:1000'],
        ]);

        $member->update([
            'status' => Member::STATUS_REJECTED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_note' => $request->rejection_note,
        ]);

        return back()->with('status', 'Anggota ditolak.');
    }
}
