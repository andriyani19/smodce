<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pertemuan;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $semua = Pertemuan::with('kegiatan')->orderByDesc('tanggal')->orderByDesc('id')->get();

        $tanggal = $request->query('tanggal');

        if ($request->query('p')) {
            $pertemuan = $semua->firstWhere('id', (int) $request->query('p'));
        } elseif ($tanggal) {
            $pertemuan = $semua->first(fn ($p) => $p->tanggal->toDateString() === $tanggal);
        } else {
            $pertemuan = $semua->first(fn ($p) => $p->tanggal->lte(today())) ?? $semua->first();
        }

        $tanggal = $pertemuan?->tanggal->toDateString() ?? ($tanggal ?: today()->toDateString());

        $harian   = $semua->filter(fn ($p) => $p->tanggal->toDateString() === $tanggal)->values();
        $terakhir = $semua->take(6)->values();

        $absensis = $pertemuan
            ? $pertemuan->absensis()->with('anggota')->get()
                ->sortBy(fn ($a) => mb_strtolower($a->anggota->nama_panggung))->values()
            : collect();

        $hitung = $absensis->countBy('status');
        $stat = collect(Absensi::STATUS)->keys()
            ->mapWithKeys(fn ($s) => [$s => $hitung[$s] ?? 0])->all();

        return view('ketua.absensi.index', compact('pertemuan', 'tanggal', 'harian', 'terakhir', 'absensis', 'stat'));
    }
}