<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Aktivitas;
use App\Models\Anggota;
use App\Models\KasPembayaran;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Pertemuan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();
        $saldo = (int) Pemasukan::sum('jumlah') - (int) Pengeluaran::sum('jumlah');

        // jumlah anggota yang masih punya tunggakan kas
        $totalPertemuan = Pertemuan::where('jenis', 'rutin')->count();
        $sudah = KasPembayaran::selectRaw('anggota_id, COUNT(*) as n')
            ->groupBy('anggota_id')->pluck('n', 'anggota_id');
        $belumBayar = Anggota::pluck('id')
            ->filter(fn ($id) => ($sudah[$id] ?? 0) < $totalPertemuan)->count();

        $aktivitas = Aktivitas::with('user')->latest()->limit(10)->get();

        return view('ketua.dashboard', compact('totalAnggota', 'saldo', 'belumBayar', 'aktivitas'));
    }
}