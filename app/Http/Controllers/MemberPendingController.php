<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberPendingController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $member = Auth::guard('member')->user();

        if ($member?->status !== Member::STATUS_PENDING) {
            return redirect()->route('member.dashboard');
        }

        return view('member.pending', [
            'member' => $member,
        ]);
    }
}
