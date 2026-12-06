<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::with(['pertemuan.absensis', 'anggotas'])
            ->orderByDesc('tanggal')->get();

        return view('ketua.kegiatan.index', compact('kegiatans'));
    }
}