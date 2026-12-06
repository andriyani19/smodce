<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    /** Halaman ganti password (GET /ganti-password) */
    public function edit()
    {
        return view('auth.ganti-password'); // sesuaikan jika file blade-mu ada di folder lain
    }

    /** Simpan password baru (POST /ganti-password) */
    public function update(Request $request)
    {
        $user  = $request->user();
        $wajib = $user->must_change_password;

        $rules = ['password' => ['required', 'string', 'min:8', 'confirmed']];
        if (! $wajib) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $data = $request->validate($rules, [
            'password.min'                      => 'Password minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi password tidak sama.',
            'current_password.current_password' => 'Password saat ini salah.',
        ]);

        if (Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => 'Password baru tidak boleh sama dengan password sebelumnya.']);
        }

        // 'password' => 'hashed' di casts() model User akan meng-hash otomatis
        $user->update(['password' => $data['password'], 'must_change_password' => false]);

        return redirect($user->dashboardUrl() ?? route('home'))
            ->with('success', 'Password berhasil diganti.');
    }
}