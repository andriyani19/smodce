<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Pertemuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private const DAFTAR = [
        'keuangan' => ['nama' => 'Laporan Keuangan', 'oleh' => 'Bendahara'],
        'absensi'  => ['nama' => 'Rekap Absensi',    'oleh' => 'Sekretaris'],
        'kegiatan' => ['nama' => 'Rekap Kegiatan',   'oleh' => 'Sekretaris'],
    ];

    public function index(Request $request)
    {
        $bulan = $request->query('bulan');

        $bulanList = collect([
            Pemasukan::selectRaw("DATE_FORMAT(tanggal,'%Y-%m') as ym")->distinct()->pluck('ym'),
            Pengeluaran::selectRaw("DATE_FORMAT(tanggal,'%Y-%m') as ym")->distinct()->pluck('ym'),
            Pertemuan::selectRaw("DATE_FORMAT(tanggal,'%Y-%m') as ym")->distinct()->pluck('ym'),
            Kegiatan::selectRaw("DATE_FORMAT(tanggal,'%Y-%m') as ym")->distinct()->pluck('ym'),
        ])->flatten()->unique()->sortDesc()->values()
            ->mapWithKeys(fn ($ym) => [$ym => Carbon::parse($ym . '-01')->translatedFormat('F Y')]);

        $periode = $bulan && isset($bulanList[$bulan]) ? $bulanList[$bulan] : 'Semua bulan';
        $laporans = self::DAFTAR;

        return view('ketua.laporan.index', compact('laporans', 'bulanList', 'bulan', 'periode'));
    }

    public function download(Request $request, string $jenis)
    {
        $bulan = $request->query('bulan');
        if ($bulan && ! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            abort(404);
        }

        $label = $bulan ? Carbon::parse($bulan . '-01')->translatedFormat('F Y') : 'Semua Bulan';
        $judul = self::DAFTAR[$jenis]['nama'] . ' SMODCE - ' . $label;

        $rows = match ($jenis) {
            'keuangan' => $this->keuangan($bulan),
            'absensi'  => $this->absensi($bulan),
            'kegiatan' => $this->kegiatan($bulan),
        };

        return response()->streamDownload(function () use ($judul, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar Excel membaca huruf dengan benar
            fputcsv($out, [$judul], ';');
            fputcsv($out, ['Dicetak', now()->translatedFormat('d F Y H:i')], ';');
            fputcsv($out, [], ';');
            foreach ($rows as $r) {
                fputcsv($out, $r, ';');
            }
            fclose($out);
        }, 'laporan-' . $jenis . '-' . ($bulan ?: 'semua') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function keuangan(?string $bulan): array
    {
        $rows = [['REKAP BULANAN'], ['Bulan', 'Pemasukan', 'Pengeluaran', 'Saldo akhir bulan']];

        $in  = Pemasukan::selectRaw("DATE_FORMAT(tanggal,'%Y-%m') as ym, SUM(jumlah) as total")->groupBy('ym')->pluck('total', 'ym');
        $out = Pengeluaran::selectRaw("DATE_FORMAT(tanggal,'%Y-%m') as ym, SUM(jumlah) as total")->groupBy('ym')->pluck('total', 'ym');

        $saldo = 0;
        foreach ($in->keys()->merge($out->keys())->unique()->sort() as $ym) {
            $m = (int) ($in[$ym] ?? 0);
            $k = (int) ($out[$ym] ?? 0);
            $saldo += $m - $k;
            if (! $bulan || $bulan === $ym) {
                $rows[] = [Carbon::parse($ym . '-01')->translatedFormat('F Y'), $m, $k, $saldo];
            }
        }

        $rows[] = [];
        $rows[] = ['RINCIAN TRANSAKSI'];
        $rows[] = ['Tanggal', 'Jenis', 'Kategori', 'Catatan', 'Jumlah'];

        $filter = fn ($q) => $bulan ? $q->whereRaw("DATE_FORMAT(tanggal,'%Y-%m') = ?", [$bulan]) : $q;

        $detail = $filter(Pemasukan::query())->get()->map(fn ($p) => [$p->tanggal, 'Masuk', $p, $p->jumlah])
            ->concat($filter(Pengeluaran::query())->get()->map(fn ($p) => [$p->tanggal, 'Keluar', $p, $p->jumlah]))
            ->sortBy(fn ($r) => $r[0]->format('Ymd'));

        foreach ($detail as [$tgl, $jenis, $p, $jumlah]) {
            $rows[] = [$tgl->format('d/m/Y'), $jenis, $p->kategori_label, $p->catatan, $jumlah];
        }

        return $rows;
    }

    private function absensi(?string $bulan): array
    {
        $ids = Pertemuan::when($bulan, fn ($q) => $q->whereRaw("DATE_FORMAT(tanggal,'%Y-%m') = ?", [$bulan]))->pluck('id');

        $counts = Absensi::whereIn('pertemuan_id', $ids)
            ->selectRaw('anggota_id, status, COUNT(*) as n')->groupBy('anggota_id', 'status')
            ->get()->groupBy('anggota_id');

        $rows = [['Nama panggung', 'Nama lengkap', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Total tercatat']];

        foreach (Anggota::orderBy('nama_panggung')->get() as $a) {
            $c = $counts->get($a->id, collect())->pluck('n', 'status');
            $rows[] = [
                $a->nama_panggung, $a->nama_lengkap,
                $c['hadir'] ?? 0, $c['izin'] ?? 0, $c['sakit'] ?? 0, $c['alpa'] ?? 0, $c->sum(),
            ];
        }

        return $rows;
    }

    private function kegiatan(?string $bulan): array
    {
        $rows = [['Tanggal', 'Nama kegiatan', 'Kategori', 'Deskripsi', 'Hadir', 'Izin', 'Sakit', 'Alpa']];

        $list = Kegiatan::with('pertemuan.absensis')
            ->when($bulan, fn ($q) => $q->whereRaw("DATE_FORMAT(tanggal,'%Y-%m') = ?", [$bulan]))
            ->orderBy('tanggal')->get();

        foreach ($list as $k) {
            $h = $k->pertemuan?->absensis->countBy('status') ?? collect();
            $rows[] = [
                $k->tanggal->format('d/m/Y'), $k->nama_kegiatan, $k->kategori_label, $k->deskripsi,
                $h['hadir'] ?? 0, $h['izin'] ?? 0, $h['sakit'] ?? 0, $h['alpa'] ?? 0,
            ];
        }

        return $rows;
    }
}