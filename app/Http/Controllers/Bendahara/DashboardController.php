<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\KasPembayaran;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Pertemuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();

        $pemasukanBulanIni = (int) Pemasukan::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)->sum('jumlah');

        $pengeluaranBulanIni = (int) Pengeluaran::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)->sum('jumlah');

        $saldo = (int) Pemasukan::sum('jumlah') - (int) Pengeluaran::sum('jumlah');

        $totalPertemuan = Pertemuan::where('jenis', 'rutin')->count();
        $sudahBayar = KasPembayaran::selectRaw('anggota_id, COUNT(*) as n')
            ->groupBy('anggota_id')->pluck('n', 'anggota_id');

        $tunggakan = Anggota::orderBy('nama_panggung')->get()
            ->each(function ($a) use ($totalPertemuan, $sudahBayar) {
                $a->belum_bayar     = max($totalPertemuan - ($sudahBayar[$a->id] ?? 0), 0);
                $a->total_tunggakan = $a->belum_bayar * Pemasukan::KAS_PER_PERTEMUAN;
            })
            ->filter(fn ($a) => $a->belum_bayar > 0)
            ->values();

        $belumBayarKas = (int) $tunggakan->sum('total_tunggakan');

        return view('bendahara.dashboard', compact(
            'saldo', 'pemasukanBulanIni', 'pengeluaranBulanIni',
            'belumBayarKas', 'tunggakan', 'totalPertemuan'
        ));
    }

    /** Catat pembayaran kas: melunasi pertemuan terlama yang belum dibayar */
    public function bayar(Request $request)
    {
        $data = $request->validate([
            'anggota_id'       => ['required', 'exists:anggotas,id'],
            'jumlah_pertemuan' => ['required', 'integer', 'min:1'],
        ]);

        $anggota = Anggota::findOrFail($data['anggota_id']);

        $sudah = KasPembayaran::where('anggota_id', $anggota->id)->pluck('pertemuan_id');
        $belum = Pertemuan::where('jenis', 'rutin')
            ->whereNotIn('id', $sudah)
            ->orderBy('tanggal')->orderBy('id')
            ->limit($data['jumlah_pertemuan'])
            ->get();

        if ($belum->count() < $data['jumlah_pertemuan']) {
            return back()->withInput()->withErrors([
                'jumlah_pertemuan' => 'Jumlah melebihi tunggakan anggota ini (' . $belum->count() . ' pertemuan).',
            ]);
        }

        DB::transaction(function () use ($anggota, $belum) {
            $pemasukan = Pemasukan::create([
                'tanggal'  => today(),
                'kategori' => 'kas_anggota',
                'catatan'  => 'Kas ' . $anggota->nama_panggung . ' · ' . $belum->count() . ' pertemuan',
                'jumlah'   => $belum->count() * Pemasukan::KAS_PER_PERTEMUAN,
            ]);

            foreach ($belum as $p) {
                KasPembayaran::create([
                    'pertemuan_id' => $p->id,
                    'anggota_id'   => $anggota->id,
                    'pemasukan_id' => $pemasukan->id,
                ]);
            }
        });

        return redirect()->route('bendahara.dashboard')
            ->with('success', 'Pembayaran kas ' . $anggota->nama_panggung . ' berhasil dicatat.');
    }
}