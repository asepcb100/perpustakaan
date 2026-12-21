<?php

namespace App\Http\Controllers;

use App\Models\LibrarySetting;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LibrarySettingController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'library-settings',
        ];
    }

    public function index()
    {
        $librarySettings = LibrarySetting::query()
            ->orderBy('key')
            ->get();

        return view('modules.library-settings.index', array_merge($this->shellData(), [
            'librarySettings' => $librarySettings,
            'total' => $librarySettings->count(),
        ]));
    }

    public function create()
    {
        return view('modules.library-settings.create', array_merge($this->shellData(), [
            'librarySetting' => new LibrarySetting(),
        ]));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', 'unique:library_settings,key'],
            'value' => ['nullable', 'string'],
            'type' => ['nullable', 'string', 'default:string'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        LibrarySetting::create($validated);

        return redirect()
            ->route('library-settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function edit(LibrarySetting $librarySetting)
    {
        return view('modules.library-settings.edit', array_merge($this->shellData(), [
            'librarySetting' => $librarySetting,
        ]));
    }

    public function update(Request $request, LibrarySetting $librarySetting)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', Rule::unique('library_settings', 'key')->ignore($librarySetting->id)],
            'value' => ['nullable', 'string'],
            'type' => ['nullable', 'string', 'default:string'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $librarySetting->update($validated);

        return redirect()
            ->route('library-settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function destroy(LibrarySetting $librarySetting)
    {
        $librarySetting->delete();

        return redirect()
            ->route('library-settings.index')
            ->with('success', 'Pengaturan berhasil dihapus.');
    }
}
