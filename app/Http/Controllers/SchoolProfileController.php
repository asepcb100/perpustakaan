<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use App\Support\ModuleMenu;
use Illuminate\Http\Request;

class SchoolProfileController extends Controller
{
    private function shellData(): array
    {
        return [
            'menuGroups' => ModuleMenu::groups(),
            'activeModule' => 'school-profiles',
        ];
    }

    public function index()
    {
        $schoolProfile = SchoolProfile::query()->oldest('id')->first();

        return view('modules.school-profiles.show', array_merge($this->shellData(), [
            'schoolProfile' => $schoolProfile,
        ]));
    }

    public function edit(SchoolProfile $schoolProfile)
    {
        return view('modules.school-profiles.edit', array_merge($this->shellData(), [
            'schoolProfile' => $schoolProfile,
        ]));
    }

    public function update(Request $request, SchoolProfile $schoolProfile)
    {
        $validated = $this->validated($request);

        if ($request->boolean('remove_logo') && $schoolProfile->logo_path) {
            $this->deleteStoredFile($schoolProfile->logo_path);
            $validated['logo_path'] = null;
        }

        if ($request->hasFile('logo')) {
            $old = $schoolProfile->logo_path;
            $validated['logo_path'] = $request->file('logo')->store('school-logos', 'public');
            if ($old) {
                $this->deleteStoredFile($old);
            }
        }

        if ($request->boolean('remove_library_photo') && $schoolProfile->library_photo_path) {
            $this->deleteStoredFile($schoolProfile->library_photo_path);
            $validated['library_photo_path'] = null;
        }

        if ($request->hasFile('library_photo')) {
            $oldPhoto = $schoolProfile->library_photo_path;
            $validated['library_photo_path'] = $request->file('library_photo')->store('school-library-photos', 'public');
            if ($oldPhoto) {
                $this->deleteStoredFile($oldPhoto);
            }
        }

        $schoolProfile->update($validated);

        return redirect()
            ->route('school-profiles.index')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'npsn' => ['nullable', 'string', 'max:20'],
            'level' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'maps_url' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'library_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_library_photo' => ['nullable', 'boolean'],
            'principal_name' => ['nullable', 'string', 'max:255'],
            'principal_nip' => ['nullable', 'string', 'max:50'],
            'head_librarian_name' => ['nullable', 'string', 'max:255'],
            'head_librarian_nip' => ['nullable', 'string', 'max:50'],
            'kiosk_pin' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama sekolah wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'maps_url.url' => 'Format link Google Maps tidak valid.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat JPG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
            'library_photo.image' => 'Foto perpustakaan harus berupa gambar.',
            'library_photo.mimes' => 'Foto perpustakaan harus berformat JPG, PNG, atau WEBP.',
            'library_photo.max' => 'Ukuran foto perpustakaan maksimal 4MB.',
        ]);
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! $path || \Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '/'])) {
            return;
        }
        $normalized = \Illuminate\Support\Str::startsWith($path, 'storage/')
            ? substr($path, strlen('storage/'))
            : $path;
        \Illuminate\Support\Facades\Storage::disk('public')->delete($normalized);
    }
}
