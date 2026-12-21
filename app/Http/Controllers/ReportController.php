<?php

namespace App\Http\Controllers;

use App\Enums\LoanStatus;
use App\Enums\ProcurementStatus;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Member;
use App\Models\ProcurementRequest;
use App\Models\Visit;
use App\Support\ModuleMenu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('from') ?: Carbon::today()->subDays(29);
        $to = $request->date('to') ?: Carbon::today();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $fromDate = $from->toDateString();
        $toDate = $to->toDateString();
        $today = Carbon::today()->toDateString();

        $visitQuery = Visit::query()->whereBetween('visit_date', [$fromDate, $toDate]);
        $visitTotal = (clone $visitQuery)->count();
        $visitByType = (clone $visitQuery)
            ->select('visitor_type', DB::raw('count(*) as total'))
            ->groupBy('visitor_type')
            ->pluck('total', 'visitor_type');
        $visitsPerDay = (clone $visitQuery)
            ->select('visit_date', DB::raw('count(*) as total'))
            ->groupBy('visit_date')
            ->orderBy('visit_date')
            ->get();

        $loanTotal = Loan::query()->whereBetween('loan_date', [$fromDate, $toDate])->count();
        $activeLoans = LoanItem::query()
            ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
            ->count();
        $returnedInRange = LoanItem::query()
            ->whereBetween(DB::raw('date(returned_at)'), [$fromDate, $toDate])
            ->count();
        $overdueItems = LoanItem::query()
            ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
            ->whereDate('due_date', '<', $today)
            ->count();

        $recentLoans = Loan::query()
            ->with(['member:id,name,member_no'])
            ->withCount('items')
            ->whereBetween('loan_date', [$fromDate, $toDate])
            ->latest('loan_date')
            ->latest('created_at')
            ->limit(10)
            ->get();

        $recentReturns = LoanItem::query()
            ->with(['loan.member:id,name,member_no', 'bookCopy.book:id,title', 'returnedBy:id,name'])
            ->whereNotNull('returned_at')
            ->whereBetween(DB::raw('date(returned_at)'), [$fromDate, $toDate])
            ->latest('returned_at')
            ->limit(10)
            ->get();

        $overdueList = LoanItem::query()
            ->with(['loan.member:id,name,member_no', 'bookCopy.book:id,title'])
            ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
            ->whereDate('due_date', '<', $today)
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        $procurementTotal = ProcurementRequest::query()->whereBetween(DB::raw('date(created_at)'), [$fromDate, $toDate])->count();
        $procurementByStatus = ProcurementRequest::query()
            ->whereBetween(DB::raw('date(created_at)'), [$fromDate, $toDate])
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
        $recentProcurements = ProcurementRequest::query()
            ->with('requester:id,name')
            ->withCount('items')
            ->whereBetween(DB::raw('date(created_at)'), [$fromDate, $toDate])
            ->latest()
            ->limit(10)
            ->get();

        $topVisitors = Visit::query()
            ->whereBetween('visit_date', [$fromDate, $toDate])
            ->whereNotNull('member_id')
            ->select('member_id', DB::raw('count(*) as total'))
            ->groupBy('member_id')
            ->orderByDesc('total')
            ->limit(10)
            ->with('member:id,name,member_no,class_name')
            ->get();

        $recentVisits = Visit::query()
            ->with('member:id,name,member_no')
            ->whereBetween('visit_date', [$fromDate, $toDate])
            ->latest('visited_at')
            ->limit(10)
            ->get();

        $maxVisit = max(1, (int) ($visitsPerDay->max('total') ?? 1));

        return view('modules.reports.index', [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'reports',
            'from' => $fromDate,
            'to' => $toDate,
            'visitTotal' => $visitTotal,
            'visitByType' => $visitByType,
            'visitsPerDay' => $visitsPerDay,
            'loanTotal' => $loanTotal,
            'activeLoans' => $activeLoans,
            'returnedInRange' => $returnedInRange,
            'overdueItems' => $overdueItems,
            'recentLoans' => $recentLoans,
            'recentReturns' => $recentReturns,
            'overdueList' => $overdueList,
            'procurementTotal' => $procurementTotal,
            'procurementByStatus' => $procurementByStatus,
            'recentProcurements' => $recentProcurements,
            'topVisitors' => $topVisitors,
            'recentVisits' => $recentVisits,
            'maxVisit' => $maxVisit,
            'procurementStatuses' => ProcurementStatus::cases(),
        ]);
    }
}
