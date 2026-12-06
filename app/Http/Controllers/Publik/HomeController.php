<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $pengurus         = User::pengurus()->get();
        $anggotas         = Anggota::orderBy('nama_panggung')->get();
        $kegiatans        = Kegiatan::orderByDesc('tanggal')->get();
        $dokumentasis     = Dokumentasi::latest()->take(6)->get();
        $totalDokumentasi = Dokumentasi::count();

        return view('public.home', compact(
            'pengurus', 'anggotas', 'kegiatans', 'dokumentasis', 'totalDokumentasi'
        ));
    }
}