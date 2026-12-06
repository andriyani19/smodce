<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Pemasukan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemasukanController extends Controller
{
    public function index(Request $request)
    {
        $bulan    = $request->query('bulan');
        $kategori = $request->query('kategori');

        $query = Pemasukan::query();
        if ($bulan) {
            $query->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan]);
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $total      = (int) (clone $query)->sum('jumlah');
        $pemasukans = $query->orderByDesc('tanggal')->orderByDesc('id')->get();

        $bulanList = Pemasukan::selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as ym")
            ->distinct()->orderByDesc('ym')->pluck('ym')
            ->mapWithKeys(fn ($ym) => [$ym => Carbon::parse($ym . '-01')->translatedFormat('F Y')]);

        return view('bendahara.pemasukan.index', [
            'pemasukans'     => $pemasukans,
            'total'          => $total,
            'bulan'          => $bulan,
            'kategori'       => $kategori,
            'bulanList'      => $bulanList,
            'kategoriManual' => Pemasukan::kategoriManual(),
        ]);
    }

    public function store(Request $request)
    {
        Pemasukan::create($this->validated($request));

        return redirect()->route('bendahara.pemasukan.index')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    public function update(Request $request, Pemasukan $pemasukan)
    {
        abort_if($pemasukan->kategori === 'kas_anggota', 403, 'Kas anggota tidak bisa diedit, hapus lalu catat ulang dari dashboard.');

        $pemasukan->update($this->validated($request));

        return redirect()->route('bendahara.pemasukan.index')
            ->with('success', 'Pemasukan berhasil diperbarui.');
    }

    public function destroy(Pemasukan $pemasukan)
    {
        $pemasukan->delete(); // pembayaran kas terkait ikut terhapus (kembali jadi tunggakan)

        return redirect()->route('bendahara.pemasukan.index')
            ->with('success', 'Pemasukan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'tanggal'       => ['required', 'date'],
            'kategori'      => ['required', Rule::in(array_keys(Pemasukan::kategoriManual()))],
            'kategori_lain' => ['nullable', 'required_if:kategori,lainnya', 'string', 'max:50'],
            'catatan'       => ['nullable', 'string', 'max:150'],
            'jumlah'        => ['required', 'integer', 'min:1'],
        ]);

        if ($data['kategori'] !== 'lainnya') {
            $data['kategori_lain'] = null;
        }

        return $data;
    }
}