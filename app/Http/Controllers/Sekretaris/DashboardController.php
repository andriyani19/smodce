<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kegiatan;

class DashboardController extends Controller
{
    public function index()
    {
        $anggotas     = Anggota::orderBy('nama_panggung')->get();
        $totalAnggota = $anggotas->count();

        $kegiatanBulanIni = Kegiatan::whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->count();

        // Mendatang = hari ini dan seterusnya
        $kegiatanMendatang = Kegiatan::whereDate('tanggal', '>=', today())->count();

        return view('sekretaris.dashboard', compact(
            'anggotas', 'totalAnggota', 'kegiatanBulanIni', 'kegiatanMendatang'
        ));
    }
}