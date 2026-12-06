<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::orderBy('nama_panggung')->get();

        return view('sekretaris.anggota.index', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('anggota', 'public');
        }

        Anggota::create($data);

        return back()->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function update(Request $request, Anggota $anggota)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }
            $data['foto'] = $request->file('foto')->store('anggota', 'public');
        } else {
            unset($data['foto']);
        }

        $anggota->update($data);

        return back()->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->foto) {
            Storage::disk('public')->delete($anggota->foto);
        }
        $anggota->delete();

        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    /** Validasi dipakai bersama oleh tambah & edit */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'nama_panggung' => ['required', 'string', 'max:50'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'instagram'     => ['nullable', 'string', 'max:50'],
            'role_model_1'  => ['nullable', 'string', 'max:100'],
            'role_model_2'  => ['nullable', 'string', 'max:100'],
            'emoji'         => ['nullable', 'string', 'max:16'],
            'quotes'        => ['nullable', 'string', 'max:255'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang (maks :max).',
            'date'     => ':attribute tidak valid.',
            'before'   => ':attribute harus sebelum hari ini.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ], [
            'nama_lengkap'  => 'Nama lengkap',
            'nama_panggung' => 'Nama panggung',
            'tanggal_lahir' => 'Tanggal lahir',
            'instagram'     => 'Instagram',
            'role_model_1'  => 'Role model 1',
            'role_model_2'  => 'Role model 2',
            'emoji'         => 'Emoji',
            'quotes'        => 'Quotes',
            'foto'          => 'Foto',
        ]);

        if (! empty($data['instagram'])) {
            $data['instagram'] = ltrim($data['instagram'], '@');
        }

        return $data;
    }
}