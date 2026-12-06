<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DataPengurusController extends Controller
{
    public function index()
    {
        $penguruses = User::pengurus()->get();

        return view('admin.pengurus.index', compact('penguruses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'role'     => ['required', Rule::in(array_keys(User::ROLE_LABELS))],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
            'foto'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($error = $this->jabatanTerisi($data['role'])) {
            return back()->withInput()->withErrors(['role' => $error]);
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengurus', 'public');
        }

        // password dari Admin hanya sementara, pengurus wajib menggantinya saat login pertama
        $data['must_change_password'] = true;

        User::create($data);

        return redirect()->route('admin.pengurus.index')
            ->with('success', 'Pengurus berhasil ditambahkan. Berikan password sementara kepadanya, ia akan diminta menggantinya saat login.');
    }

    public function update(Request $request, User $pengurus)
    {
        abort_if($pengurus->role === 'admin', 404);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'role'     => ['required', Rule::in(array_keys(User::ROLE_LABELS))],
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($pengurus->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:100', 'confirmed'],
            'foto'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($error = $this->jabatanTerisi($data['role'], $pengurus->id)) {
            return back()->withInput()->withErrors(['role' => $error]);
        }

        if ($request->filled('password')) {
            // reset oleh Admin: pengurus wajib mengganti lagi saat login berikutnya
            $data['must_change_password'] = true;
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('foto')) {
            if ($pengurus->foto) {
                Storage::disk('public')->delete($pengurus->foto);
            }
            $data['foto'] = $request->file('foto')->store('pengurus', 'public');
        } else {
            unset($data['foto']);
        }

        $pengurus->update($data);

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(User $pengurus)
    {
        abort_if($pengurus->role === 'admin', 404);

        if ($pengurus->foto) {
            Storage::disk('public')->delete($pengurus->foto);
        }
        $pengurus->delete();

        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus berhasil dihapus.');
    }

    /** Satu jabatan hanya boleh dipegang satu orang. Mengembalikan pesan error atau null. */
    private function jabatanTerisi(string $role, ?int $exceptUserId = null): ?string
    {
        $pemegang = User::where('role', $role)
            ->when($exceptUserId, fn ($q) => $q->where('id', '!=', $exceptUserId))
            ->first();

        return $pemegang
            ? User::ROLE_LABELS[$role] . ' sudah dipegang oleh ' . $pemegang->name . '.'
            : null;
    }
}