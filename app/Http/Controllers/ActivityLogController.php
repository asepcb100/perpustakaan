<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\ModuleMenu;

class ActivityLogController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'activity-logs',
        ];
    }

    public function index()
    {
        $activityLogs = ActivityLog::query()
            ->with('user')
            ->orderByDesc('created_at')
            ->get();

        return view('modules.activity-logs.index', array_merge($this->shellData(), [
            'activityLogs' => $activityLogs,
            'total' => $activityLogs->count(),
        ]));
    }
}
