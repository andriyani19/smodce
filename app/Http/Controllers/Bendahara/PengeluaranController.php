<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $bulan    = $request->query('bulan');
        $kategori = $request->query('kategori');

        $query = Pengeluaran::query();
        if ($bulan) {
            $query->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan]);
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $total        = (int) (clone $query)->sum('jumlah');
        $pengeluarans = $query->orderByDesc('tanggal')->orderByDesc('id')->get();

        $bulanList = Pengeluaran::selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as ym")
            ->distinct()->orderByDesc('ym')->pluck('ym')
            ->mapWithKeys(fn ($ym) => [$ym => Carbon::parse($ym . '-01')->translatedFormat('F Y')]);

        return view('bendahara.pengeluaran.index', compact(
            'pengeluarans', 'total', 'bulan', 'kategori', 'bulanList'
        ));
    }

    public function store(Request $request)
    {
        Pengeluaran::create($this->validated($request));

        return redirect()->route('bendahara.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update($this->validated($request));

        return redirect()->route('bendahara.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('bendahara.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'tanggal'       => ['required', 'date'],
            'kategori'      => ['required', Rule::in(array_keys(Pengeluaran::KATEGORI))],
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