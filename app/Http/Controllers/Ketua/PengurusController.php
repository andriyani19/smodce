<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengurusController extends Controller
{
    private const ROLES = ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara'];

    public function index()
    {
        $penguruses = User::pengurus()->get();

        $anggotas = Anggota::whereNotIn('id', User::whereNotNull('anggota_id')->pluck('anggota_id'))
            ->orderBy('nama_panggung')->get();

        return view('ketua.pengurus.index', [
            'penguruses'  => $penguruses,
            'anggotas'    => $anggotas,
            'roleOptions' => $this->roleOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggotas,id', 'unique:users,anggota_id'],
            'role'       => ['required', Rule::in(array_keys($this->roleOptions()))],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
        ], [
            'anggota_id.unique' => 'Anggota ini sudah menjadi pengurus.',
            'role.in'           => 'Jabatan tidak valid untuk akun Anda.',
        ]);

        if ($data['role'] === 'ketua' && User::where('role', 'ketua')->exists()) {
            return back()->withInput()->withErrors(['role' => 'Ketua sudah ada. Ubah jabatan ketua lama lebih dulu.']);
        }

        $anggota = Anggota::findOrFail($data['anggota_id']);

        User::create([
            'name'                 => $anggota->nama_lengkap,
            'email'                => $data['email'],
            'role'                 => $data['role'],
            'foto'                 => $anggota->foto,
            'anggota_id'           => $anggota->id,
            'password'             => $anggota->tanggal_lahir->format('dmY'),
            'must_change_password' => true,
        ]);

        return back()->with('success', 'Pengurus ' . $anggota->nama_lengkap . ' ditambahkan. Password awal: tanggal lahir (ddmmyyyy).');
    }

    public function update(Request $request, User $pengurus)
    {
        $this->authorizeTarget($pengurus);
        $isSelf = $pengurus->id === auth()->id();

        $data = $request->validate([
            'role'           => [$isSelf ? 'nullable' : 'required', Rule::in(array_keys($this->roleOptions()))],
            'email'          => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengurus->id)],
            'reset_password' => ['nullable', 'boolean'],
        ]);

        $role = $isSelf ? $pengurus->role : $data['role'];

        if ($role === 'ketua' && User::where('role', 'ketua')->where('id', '!=', $pengurus->id)->exists()) {
            return back()->withInput()->withErrors(['role' => 'Ketua sudah ada.']);
        }

        $update = ['email' => $data['email'], 'role' => $role];

        if ($request->boolean('reset_password')) {
            if (! $pengurus->anggota) {
                return back()->withInput()->withErrors(['reset_password' => 'Akun ini tidak terhubung ke data anggota, password tidak bisa direset otomatis.']);
            }
            $update['password'] = $pengurus->anggota->tanggal_lahir->format('dmY');
            $update['must_change_password'] = true;
        }

        $pengurus->update($update);

        return back()->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(User $pengurus)
    {
        $this->authorizeTarget($pengurus);

        if ($pengurus->id === auth()->id()) {
            return back()->withErrors(['hapus' => 'Anda tidak bisa menghapus akun sendiri.']);
        }

        $pengurus->delete();

        return back()->with('success', 'Pengurus berhasil dihapus.');
    }

    /** Ketua boleh memilih semua jabatan, wakil tidak boleh menunjuk ketua */
    private function roleOptions(): array
    {
        $roles = User::ROLE_LABELS;
        if (auth()->user()->role !== 'ketua') {
            unset($roles['ketua']);
        }

        return $roles;
    }

        private function authorizeTarget(User $target): void
    {
        abort_unless(
            in_array($target->role, self::ROLES, true),
            403,
            'authorizeTarget: role akun tidak dikenali: "' . $target->role . '".'
        );

        abort_if(
            auth()->user()->role !== 'ketua' && $target->role === 'ketua',
            403,
            'authorizeTarget: wakil tidak boleh mengubah ketua.'
        );
    }
}