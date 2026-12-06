<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Pertemuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $jenis     = $request->query('jenis') === 'kegiatan' ? 'kegiatan' : 'rutin';
        $kegiatans = Kegiatan::whereDate('tanggal', '<=', today())->orderByDesc('tanggal')->get();
        $kegiatan  = null;

        if ($jenis === 'rutin') {
            $tanggal   = $this->parseTanggal($request->query('tanggal'));
            $pertemuan = Pertemuan::where('jenis', 'rutin')->whereDate('tanggal', $tanggal)->first();
        } else {
            $kegiatan  = $kegiatans->firstWhere('id', (int) $request->query('kegiatan')) ?? $kegiatans->first();
            $tanggal   = $kegiatan?->tanggal->toDateString() ?? today()->toDateString();
            $pertemuan = $kegiatan ? Pertemuan::where('kegiatan_id', $kegiatan->id)->first() : null;
        }

        $absensi = $pertemuan
            ? Absensi::where('pertemuan_id', $pertemuan->id)->get()->keyBy('anggota_id')
            : collect();

        $anggotas = $jenis === 'kegiatan'
            ? ($kegiatan?->pesertaAbsen() ?? collect())
            : Anggota::orderBy('nama_panggung')->get();
        $terakhir = Pertemuan::where('jenis', 'rutin')->orderByDesc('tanggal')->take(8)->get();

        $mingguIni = Pertemuan::where('jenis', 'rutin')->whereBetween('tanggal', [
            now()->startOfWeek()->toDateString(),
            now()->endOfWeek()->toDateString(),
        ])->count();

        return view('sekretaris.absensi.index', compact(
            'jenis', 'tanggal', 'kegiatan', 'kegiatans', 'pertemuan',
            'absensi', 'anggotas', 'terakhir', 'mingguIni'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis'       => ['required', Rule::in(['rutin', 'kegiatan'])],
            'tanggal'     => ['required_if:jenis,rutin', 'nullable', 'date', 'before_or_equal:today'],
            'kegiatan_id' => ['required_if:jenis,kegiatan', 'nullable', 'exists:kegiatans,id'],
            'keterangan'  => ['nullable', 'string', 'max:150'],
            'status'      => ['nullable', 'array'],
            'status.*'    => ['nullable', Rule::in(array_keys(Absensi::STATUS))],
            'catatan'     => ['nullable', 'array'],
            'catatan.*'   => ['nullable', 'string', 'max:150'],
        ], [
            'tanggal.required_if'     => 'Tanggal pertemuan wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal pertemuan tidak boleh di masa depan.',
            'kegiatan_id.required_if' => 'Pilih kegiatan terlebih dahulu.',
            'kegiatan_id.exists'      => 'Kegiatan tidak ditemukan.',
            'keterangan.max'          => 'Keterangan maksimal 150 karakter.',
            'catatan.*.max'           => 'Catatan maksimal 150 karakter.',
        ]);

        $jenis = $request->jenis;

        if ($jenis === 'rutin') {
        $tanggal    = Carbon::parse($request->tanggal)->toDateString();
        $pertemuan  = Pertemuan::where('jenis', 'rutin')->whereDate('tanggal', $tanggal)->first();
        $redirect   = ['jenis' => 'rutin', 'tanggal' => $tanggal];
        $anggotaIds = Anggota::pluck('id');
        } else {
            $kegiatan   = Kegiatan::findOrFail($request->kegiatan_id);
            $tanggal    = $kegiatan->tanggal->toDateString();
            $pertemuan  = Pertemuan::where('kegiatan_id', $kegiatan->id)->first();
            $redirect   = ['jenis' => 'kegiatan', 'kegiatan' => $kegiatan->id];
            $anggotaIds = $kegiatan->pesertaAbsen()->pluck('id');
        }

        $adaStatus = collect($request->input('status', []))->filter()->isNotEmpty();

        // Pertemuan baru hanya dibuat jika minimal satu anggota diberi status
        if (! $pertemuan && ! $adaStatus) {
            return back()->withInput()
                ->withErrors(['status' => 'Pilih status minimal satu anggota sebelum menyimpan.']);
        }

        $pertemuan ??= Pertemuan::create([
            'jenis'       => $jenis,
            'tanggal'     => $tanggal,
            'kegiatan_id' => $jenis === 'kegiatan' ? $request->kegiatan_id : null,
        ]);
        $pertemuan->update(['keterangan' => $request->keterangan ?: null]);

        foreach ($anggotaIds as $anggotaId) {
            $status = $request->input("status.$anggotaId");

            if ($status) {
                Absensi::updateOrCreate(
                    ['pertemuan_id' => $pertemuan->id, 'anggota_id' => $anggotaId],
                    ['status' => $status, 'catatan' => $request->input("catatan.$anggotaId") ?: null]
                );
            } else {
                Absensi::where('pertemuan_id', $pertemuan->id)
                    ->where('anggota_id', $anggotaId)->delete();
            }
        }

        return redirect()->route('sekretaris.absensi.index', $redirect)
            ->with('success', 'Absensi berhasil disimpan.');
    }

    /** Tanggal dari URL; kalau kosong, tidak valid, atau di masa depan, pakai hari ini */
    private function parseTanggal(?string $input): string
    {
        try {
            $t = $input ? Carbon::parse($input) : today();
        } catch (\Throwable $e) {
            $t = today();
        }

        return ($t->greaterThan(today()) ? today() : $t)->toDateString();
    }
}