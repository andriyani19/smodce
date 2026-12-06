<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KasPembayaran extends Model
{
    protected $fillable = ['pertemuan_id', 'anggota_id', 'pemasukan_id'];

    public function pemasukan()
    {
        return $this->belongsTo(Pemasukan::class);
    }

    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class);
    }

    /** Catat pembayaran kas: 1 pemasukan, 1 baris pembayaran per pertemuan */
    public static function catat(Anggota $anggota, Collection $pertemuans, string $tanggal, ?string $keterangan = null): Pemasukan
    {
        return DB::transaction(function () use ($anggota, $pertemuans, $tanggal, $keterangan) {
            $pemasukan = Pemasukan::create([
                'tanggal'  => $tanggal,
                'kategori' => 'kas_anggota',
                'catatan'  => $keterangan ?: 'Kas ' . $anggota->nama_panggung . ' · ' . $pertemuans->count() . ' pertemuan',
                'jumlah'   => $pertemuans->count() * Pemasukan::KAS_PER_PERTEMUAN,
            ]);

            foreach ($pertemuans as $p) {
                static::create([
                    'pertemuan_id' => $p->id,
                    'anggota_id'   => $anggota->id,
                    'pemasukan_id' => $pemasukan->id,
                ]);
            }

            return $pemasukan;
        });
    }
}