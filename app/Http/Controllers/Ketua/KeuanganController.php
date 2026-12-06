<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->query('bulan');

        $transaksi = Pemasukan::all()->map(fn ($p) => $this->baris($p, 'masuk'))
            ->concat(Pengeluaran::all()->map(fn ($p) => $this->baris($p, 'keluar')))
            ->sort(fn ($a, $b) => [$b['tgl'], $b['ts']] <=> [$a['tgl'], $a['ts']])
            ->values();

        $bulanList = $transaksi->pluck('ym')->unique()->sortDesc()->values()
            ->mapWithKeys(fn ($ym) => [$ym => Carbon::parse($ym . '-01')->translatedFormat('F Y')]);

        if ($bulan) {
            $transaksi = $transaksi->where('ym', $bulan)->values();
        }

        $now = now();
        $pemasukanBulanIni = (int) Pemasukan::whereYear('tanggal', $now->year)->whereMonth('tanggal', $now->month)->sum('jumlah');
        $pengeluaranBulanIni = (int) Pengeluaran::whereYear('tanggal', $now->year)->whereMonth('tanggal', $now->month)->sum('jumlah');
        $saldo = (int) Pemasukan::sum('jumlah') - (int) Pengeluaran::sum('jumlah');

        return view('ketua.keuangan.index', compact(
            'transaksi', 'bulanList', 'bulan', 'saldo', 'pemasukanBulanIni', 'pengeluaranBulanIni'
        ));
    }

    private function baris($model, string $jenis): array
    {
        return [
            'jenis'       => $jenis,
            'jenis_label' => $jenis === 'masuk' ? 'Masuk' : 'Keluar',
            'tanggal_fmt' => $model->tanggal->translatedFormat('d M Y'),
            'keterangan'  => $model->catatan ?: $model->kategori_label,
            'kategori'    => $model->kategori_label,
            'catatan'     => $model->catatan,
            'jumlah'      => $model->jumlah,
            'ym'          => $model->tanggal->format('Y-m'),
            'tgl'         => $model->tanggal->format('Ymd'),
            'ts'          => $model->created_at?->timestamp ?? 0,
        ];
    }
}