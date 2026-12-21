<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MemberProfileController extends Controller
{
    public function show()
    {
        $member = Auth::guard('member')->user();

        return view('member.profile.show', compact('member'));
    }

    public function update(Request $request)
    {
        $member = Auth::guard('member')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'origin' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        // Hapus foto lama jika user menekan tombol hapus foto
        if ($request->boolean('remove_photo')) {
            if ($member->photo_path && Storage::disk('public')->exists($member->photo_path)) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $validated['photo_path'] = null;
            $validated['avatar_url'] = null;
        }

        // Upload foto baru (akan menimpa & menghapus foto lama jika ada)
        if ($request->hasFile('photo')) {
            if ($member->photo_path && Storage::disk('public')->exists($member->photo_path)) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $path = $request->file('photo')->store('members', 'public');
            $validated['photo_path'] = $path;
        }

        unset($validated['photo'], $validated['remove_photo']);

        $member->update($validated);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $member = Auth::guard('member')->user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($member->password)) {
            return back()->withErrors(['current_password' => 'Akun Google belum memiliki kata sandi.']);
        }

        if (! Hash::check($request->current_password, $member->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $member->update(['password' => $request->password]);

        return back()->with('status', 'Kata sandi berhasil diubah.');
    }
}