<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil.edit', [
            'user' => $request->user()->load('department'),
        ]);
    }

    // Hanya nama dan telepon yang boleh diubah sendiri; sisanya dikelola HRD
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
        ], [
            'required'    => ':attribute wajib diisi.',
            'name.max'    => 'Nama maksimal :max karakter.',
            'phone.regex' => 'Nomor telepon tidak valid.',
        ], [
            'name'  => 'nama',
            'phone' => 'nomor telepon',
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => [
                'required', 'string', 'min:8',
                'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/',
                'confirmed', 'different:current_password',
            ],
        ], [
            'required'                          => ':attribute wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.min'                      => 'Password baru minimal :min karakter.',
            'password.regex'                    => 'Password baru harus mengandung huruf dan angka.',
            'password.confirmed'                => 'Konfirmasi password tidak cocok.',
            'password.different'                => 'Password baru tidak boleh sama dengan password saat ini.',
        ], [
            'current_password' => 'password saat ini',
            'password'         => 'password baru',
        ]);

        // Di-hash otomatis oleh cast 'hashed' di model User
        $request->user()->update(['password' => $request->password]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}
