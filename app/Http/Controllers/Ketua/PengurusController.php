<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengurusController extends Controller
{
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
        // Tidak ada input password: password awal otomatis = tanggal lahir anggota (ddmmyyyy)
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggotas,id', 'unique:users,anggota_id'],
            'role'       => ['required', Rule::in(array_keys($this->roleOptions()))],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
        ], [
            'anggota_id.unique' => 'Anggota ini sudah menjadi pengurus.',
            'role.in'           => 'Jabatan tidak valid untuk akun Anda.',
        ]);

        if ($error = $this->jabatanTerisi($data['role'])) {
            return back()->withInput()->withErrors(['role' => $error]);
        }

        $anggota = Anggota::findOrFail($data['anggota_id']);

        // ganti 'tanggal_lahir' jika nama kolom di tabel anggotas berbeda
        if (! $anggota->tanggal_lahir) {
            return back()->withInput()->withErrors([
                'anggota_id' => 'Anggota ini belum punya tanggal lahir. Lengkapi dulu di Data Anggota.',
            ]);
        }

        User::create([
            'name'                 => $anggota->nama_lengkap,
            'email'                => $data['email'],
            'role'                 => $data['role'],
            'foto'                 => $anggota->foto,
            'anggota_id'           => $anggota->id,
            'password'             => Carbon::parse($anggota->tanggal_lahir)->format('dmY'),
            'must_change_password' => true,
        ]);

        return back()->with('success', 'Pengurus ' . $anggota->nama_lengkap . ' ditambahkan. Password awalnya tanggal lahir (ddmmyyyy), akan diminta diganti saat login pertama.');
    }

    public function update(Request $request, User $pengurus)
    {
        $this->authorizeTarget($pengurus);
        $isSelf = $pengurus->id === auth()->id();

        // Ketua/wakil hanya mengubah jabatan dan email. Password tidak disentuh di sini.
        $data = $request->validate([
            'role'  => [$isSelf ? 'nullable' : 'required', Rule::in(array_keys($this->roleOptions()))],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengurus->id)],
        ]);

        $role = $isSelf ? $pengurus->role : $data['role'];

        if ($error = $this->jabatanTerisi($role, $pengurus->id)) {
            return back()->withInput()->withErrors(['role' => $error]);
        }

        $pengurus->update(['email' => $data['email'], 'role' => $role]);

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

    /** Satu jabatan hanya boleh dipegang satu orang. Mengembalikan pesan error atau null. */
    private function jabatanTerisi(string $role, ?int $exceptUserId = null): ?string
    {
        $pemegang = User::where('role', $role)
            ->when($exceptUserId, fn ($q) => $q->where('id', '!=', $exceptUserId))
            ->first();

        return $pemegang
            ? User::ROLE_LABELS[$role] . ' sudah dipegang oleh ' . $pemegang->name . '. Ubah jabatan orang tersebut lebih dulu.'
            : null;
    }

    private function authorizeTarget(User $target): void
    {
        abort_unless(
            array_key_exists($target->role, User::ROLE_LABELS),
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