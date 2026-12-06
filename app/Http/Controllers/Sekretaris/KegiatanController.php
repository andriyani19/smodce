<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::with(['anggotas', 'pertemuan.absensis'])->orderByDesc('tanggal')->get();
        $anggotas  = Anggota::orderBy('nama_panggung')->get();

        return view('sekretaris.kegiatan.index', compact('kegiatans', 'anggotas'));
    }

    public function store(Request $request)
    {
        $data    = $this->validated($request);
        $peserta = $data['peserta'] ?? [];
        unset($data['peserta']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kegiatan', 'public');
        }

        $kegiatan = Kegiatan::create($data);
        $kegiatan->anggotas()->sync($peserta);

        return redirect()->route('sekretaris.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data    = $this->validated($request);
        $peserta = $data['peserta'] ?? [];
        unset($data['peserta']);

        if ($request->hasFile('foto')) {
            if ($kegiatan->foto) {
                Storage::disk('public')->delete($kegiatan->foto);
            }
            $data['foto'] = $request->file('foto')->store('kegiatan', 'public');
        } else {
            unset($data['foto']);
        }

        $kegiatan->update($data);
        $kegiatan->anggotas()->sync($peserta);

        return redirect()->route('sekretaris.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        if ($kegiatan->foto) {
            Storage::disk('public')->delete($kegiatan->foto);
        }
        $kegiatan->delete();

        return redirect()->route('sekretaris.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'kategori'      => ['required', Rule::in(array_keys(Kegiatan::KATEGORI))],
            'kategori_lain' => ['nullable', 'required_if:kategori,lainnya', 'string', 'max:50'],
            'tanggal'       => ['required', 'date'],
            'deskripsi'     => ['nullable', 'string', 'max:1000'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'peserta'       => ['nullable', 'array'],
            'peserta.*'     => ['integer', 'exists:anggotas,id'],
        ], [
            'required'                  => ':attribute wajib diisi.',
            'kategori_lain.required_if' => 'Ketik nama kategori jika memilih Lainnya.',
            'max'                       => ':attribute terlalu panjang (maks :max).',
            'date'                      => ':attribute tidak valid.',
            'in'                        => ':attribute tidak valid.',
            'image'                     => ':attribute harus berupa gambar.',
            'mimes'                     => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'foto.max'                  => 'Ukuran foto maksimal 2 MB.',
            'peserta.*.exists'          => 'Ada peserta yang tidak ditemukan.',
        ], [
            'nama_kegiatan' => 'Nama kegiatan',
            'kategori'      => 'Kategori',
            'kategori_lain' => 'Kategori lainnya',
            'tanggal'       => 'Tanggal',
            'deskripsi'     => 'Deskripsi',
            'foto'          => 'Foto',
        ]);

        if ($data['kategori'] !== 'lainnya') {
            $data['kategori_lain'] = null;
        }

        return $data;
    }
}