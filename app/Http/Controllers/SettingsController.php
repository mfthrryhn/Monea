<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    // Halaman utama pengaturan
    public function index()
    {
        return view('settings.index', [
            'user' => auth()->user()
        ]);
    }

    // Halaman informasi profil
    public function profile()
    {
        return view('settings.profile', [
            'user' => auth()->user()
        ]);
    }

    // Memperbarui nama dan email
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'name.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        $user->update($validated);

        return redirect()
            ->route('settings.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // Halaman keamanan akun
    public function password()
    {
        return view('settings.password');
    }

    // Memperbarui password
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password lama harus diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = auth()->user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('settings.password.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
