<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\KasPembayaran;
use App\Models\Pemasukan;
use App\Models\Pertemuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasController extends Controller
{
    public function index(Request $request)
    {
        $tarif = Pemasukan::KAS_PER_PERTEMUAN;
        $rutin = Pertemuan::where('jenis', 'rutin')->orderBy('tanggal')->orderBy('id')->get();

        // pertemuan yang ditampilkan
        $tanggal = $request->query('tanggal');
        if ($tanggal) {
            $pertemuan = $rutin->first(fn ($p) => $p->tanggal->toDateString() === $tanggal);
        } else {
            $pertemuan = $rutin->filter(fn ($p) => $p->tanggal->lte(today()))->last() ?? $rutin->last();
        }
        $tanggal = $pertemuan?->tanggal->toDateString() ?? ($tanggal ?: today()->toDateString());

        $terakhir    = $rutin->reverse()->take(6)->values();
        $pembayarans = KasPembayaran::with('pemasukan')->get()->groupBy('anggota_id');

        $anggotas = Anggota::orderBy('nama_panggung')->get()->each(function ($a) use ($rutin, $pembayarans, $pertemuan, $tarif) {
            $mine    = $pembayarans->get($a->id, collect());
            $paidIds = $mine->pluck('pertemuan_id');

            $a->belum_list       = $rutin->reject(fn ($p) => $paidIds->contains($p->id))->values();
            $a->belum_bayar      = $a->belum_list->count();
            $a->total_tunggakan  = $a->belum_bayar * $tarif;
            $a->pembayaran_ini   = $pertemuan ? $mine->firstWhere('pertemuan_id', $pertemuan->id) : null;
        });

        $belumCount = $pertemuan ? $anggotas->filter(fn ($a) => ! $a->pembayaran_ini)->count() : 0;

        // data untuk form (dibaca JavaScript)
        $kasData = $anggotas->filter(fn ($a) => $a->belum_bayar > 0)
            ->mapWithKeys(fn ($a) => [$a->id => [
                'belum'     => $a->belum_bayar,
                'total'     => $a->total_tunggakan,
                'pertemuan' => $a->belum_list->map(fn ($p) => [
                    'id'    => $p->id,
                    'label' => $p->tanggal->translatedFormat('D, d M Y'),
                ])->all(),
            ]]);

        return view('bendahara.kas.index', compact(
            'anggotas', 'pertemuan', 'tanggal', 'terakhir', 'belumCount', 'kasData'
        ));
    }

    /** Catat pembayaran: pilih satu atau lebih pertemuan */
    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id'      => ['required', 'exists:anggotas,id'],
            'tanggal'         => ['required', 'date'],
            'pertemuan_ids'   => ['required', 'array', 'min:1'],
            'pertemuan_ids.*' => ['integer', 'exists:pertemuans,id'],
        ], [
            'pertemuan_ids.required' => 'Pilih minimal satu pertemuan yang dibayar.',
            'pertemuan_ids.min'      => 'Pilih minimal satu pertemuan yang dibayar.',
        ]);

        $anggota = Anggota::findOrFail($data['anggota_id']);
        $ids     = array_values(array_unique($data['pertemuan_ids']));

        $pertemuans = Pertemuan::where('jenis', 'rutin')->whereIn('id', $ids)
            ->orderBy('tanggal')->orderBy('id')->get();
        $sudah = KasPembayaran::where('anggota_id', $anggota->id)->whereIn('pertemuan_id', $ids)->exists();

        if ($pertemuans->count() !== count($ids) || $sudah) {
            return back()->withInput()->withErrors([
                'pertemuan_ids' => 'Ada pertemuan yang tidak valid atau sudah dibayar.',
            ]);
        }

        KasPembayaran::catat($anggota, $pertemuans, $data['tanggal']);

        return back()->with('success', 'Pembayaran kas ' . $anggota->nama_panggung . ' berhasil dicatat.');
    }

    /** Bayar tunggakan: jumlah rupiah, melunasi pertemuan terlama */
    public function tunggakan(Request $request)
    {
        $tarif = Pemasukan::KAS_PER_PERTEMUAN;

        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggotas,id'],
            'tanggal'    => ['required', 'date'],
            'jumlah'     => ['required', 'integer', 'min:' . $tarif],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        if ($data['jumlah'] % $tarif !== 0) {
            return back()->withInput()->withErrors([
                'jumlah' => 'Jumlah harus kelipatan Rp' . number_format($tarif, 0, ',', '.') . ' (kas per pertemuan).',
            ]);
        }

        $anggota = Anggota::findOrFail($data['anggota_id']);
        $n       = intdiv($data['jumlah'], $tarif);
        $belum   = $this->belumBayar($anggota);

        if ($belum->count() < $n) {
            return back()->withInput()->withErrors([
                'jumlah' => 'Jumlah melebihi tunggakan anggota ini (' . $belum->count() . ' pertemuan).',
            ]);
        }

        KasPembayaran::catat($anggota, $belum->take($n)->values(), $data['tanggal'], $data['keterangan'] ?? null);

        return back()->with('success', 'Tunggakan kas ' . $anggota->nama_panggung . ' berhasil dibayar.');
    }

    /** Tandai lunas satu pertemuan */
    public function lunas(Request $request)
    {
        $data = $request->validate([
            'anggota_id'   => ['required', 'exists:anggotas,id'],
            'pertemuan_id' => ['required', 'exists:pertemuans,id'],
        ]);

        $anggota   = Anggota::findOrFail($data['anggota_id']);
        $pertemuan = Pertemuan::where('jenis', 'rutin')->findOrFail($data['pertemuan_id']);

        if (KasPembayaran::where('anggota_id', $anggota->id)->where('pertemuan_id', $pertemuan->id)->exists()) {
            return back()->withErrors(['pertemuan_ids' => 'Pertemuan ini sudah lunas.']);
        }

        KasPembayaran::catat($anggota, collect([$pertemuan]), today()->toDateString());

        return back()->with('success', $anggota->nama_panggung . ' ditandai lunas.');
    }

    /** Ubah tanggal & keterangan transaksi pembayaran */
    public function update(Request $request, KasPembayaran $kasPembayaran)
    {
        $data = $request->validate([
            'tanggal'    => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        $kasPembayaran->pemasukan->update([
            'tanggal' => $data['tanggal'],
            'catatan' => $data['keterangan'],
        ]);

        return back()->with('success', 'Pembayaran kas berhasil diperbarui.');
    }

    /** Batalkan lunas: pertemuan ini kembali jadi tunggakan */
    public function destroy(KasPembayaran $kasPembayaran)
    {
        DB::transaction(function () use ($kasPembayaran) {
            $pemasukan = $kasPembayaran->pemasukan;
            $kasPembayaran->delete();

            if (KasPembayaran::where('pemasukan_id', $pemasukan->id)->count() === 0) {
                $pemasukan->delete();
            } else {
                $pemasukan->decrement('jumlah', Pemasukan::KAS_PER_PERTEMUAN);
            }
        });

        return back()->with('success', 'Status lunas dibatalkan, pertemuan kembali menjadi tunggakan.');
    }

    private function belumBayar(Anggota $anggota)
    {
        $sudah = KasPembayaran::where('anggota_id', $anggota->id)->pluck('pertemuan_id');

        return Pertemuan::where('jenis', 'rutin')->whereNotIn('id', $sudah)
            ->orderBy('tanggal')->orderBy('id')->get();
    }
}