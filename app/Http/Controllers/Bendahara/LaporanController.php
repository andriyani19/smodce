<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->query('bulan');
        $semua = $this->rekap();            // urut dari bulan terlama
        $rekap = $semua->reverse()->values(); // tampil dari bulan terbaru

        $bulanList = $rekap->pluck('label', 'ym');

        if ($bulan) {
            $rekap = $rekap->where('ym', $bulan)->values();
        }

        $now = now();
        $pemasukanBulanIni = (int) Pemasukan::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)->sum('jumlah');
        $pengeluaranBulanIni = (int) Pengeluaran::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)->sum('jumlah');
        $saldo = (int) Pemasukan::sum('jumlah') - (int) Pengeluaran::sum('jumlah');

        return view('bendahara.laporan.index', compact(
            'rekap', 'bulanList', 'bulan',
            'pemasukanBulanIni', 'pengeluaranBulanIni', 'saldo'
        ));
    }

    public function download(Request $request)
    {
        $bulan = $request->query('bulan');
        $rekap = $this->rekap();
        if ($bulan) {
            $rekap = $rekap->where('ym', $bulan)->values();
        }

        $judul = $bulan
            ? 'Laporan Keuangan SMODCE - ' . Carbon::parse($bulan . '-01')->translatedFormat('F Y')
            : 'Laporan Keuangan SMODCE - Semua Bulan';
        $nama = 'laporan-keuangan-' . ($bulan ?: 'semua') . '.csv';

        return response()->streamDownload(function () use ($judul, $rekap, $bulan) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar Excel membaca huruf dengan benar

            $row = fn (array $r) => fputcsv($out, $r, ';');

            $row([$judul]);
            $row(['Dicetak', now()->translatedFormat('d F Y H:i')]);
            $row([]);

            $row(['REKAP BULANAN']);
            $row(['Bulan', 'Pemasukan', 'Pengeluaran', 'Saldo akhir bulan']);
            foreach ($rekap as $r) {
                $row([$r['label'], $r['pemasukan'], $r['pengeluaran'], $r['saldo']]);
            }

            if ($bulan) {
                $row([]);
                $row(['RINCIAN PEMASUKAN']);
                $row(['Tanggal', 'Kategori', 'Catatan', 'Jumlah']);
                Pemasukan::whereRaw("DATE_FORMAT(tanggal,'%Y-%m') = ?", [$bulan])
                    ->orderBy('tanggal')->orderBy('id')->get()
                    ->each(fn ($p) => $row([
                        $p->tanggal->format('d/m/Y'), $p->kategori_label, $p->catatan, $p->jumlah,
                    ]));

                $row([]);
                $row(['RINCIAN PENGELUARAN']);
                $row(['Tanggal', 'Kategori', 'Catatan', 'Jumlah']);
                Pengeluaran::whereRaw("DATE_FORMAT(tanggal,'%Y-%m') = ?", [$bulan])
                    ->orderBy('tanggal')->orderBy('id')->get()
                    ->each(fn ($p) => $row([
                        $p->tanggal->format('d/m/Y'), $p->kategori_label, $p->catatan, $p->jumlah,
                    ]));
            }

            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Rekap per bulan, urut dari terlama, dengan saldo kumulatif */
    private function rekap()
    {
        $in = Pemasukan::selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as ym, SUM(jumlah) as total")
            ->groupBy('ym')->pluck('total', 'ym');
        $out = Pengeluaran::selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as ym, SUM(jumlah) as total")
            ->groupBy('ym')->pluck('total', 'ym');

        $bulans = $in->keys()->merge($out->keys())->unique()->sort()->values();

        $saldo = 0;

        return $bulans->map(function ($ym) use ($in, $out, &$saldo) {
            $m = (int) ($in[$ym] ?? 0);
            $k = (int) ($out[$ym] ?? 0);
            $saldo += $m - $k; // untuk selisih per bulan saja: $saldo = $m - $k;

            return [
                'ym'          => $ym,
                'label'       => Carbon::parse($ym . '-01')->translatedFormat('F Y'),
                'pemasukan'   => $m,
                'pengeluaran' => $k,
                'saldo'       => $saldo,
            ];
        });
    }
}