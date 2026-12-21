<?php

namespace App\Http\Controllers;

use App\Models\ImportLog;
use App\Support\ModuleMenu;

class ImportLogController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'import-logs',
        ];
    }

    public function index()
    {
        $importLogs = ImportLog::query()
            ->with('user')
            ->orderByDesc('created_at')
            ->get();

        return view('modules.import-logs.index', array_merge($this->shellData(), [
            'importLogs' => $importLogs,
            'total' => $importLogs->count(),
        ]));
    }
}
