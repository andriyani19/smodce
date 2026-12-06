<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Pemasukan extends Model
{
    use MencatatAktivitas;

    /** Tarif kas per pertemuan rutin (rupiah) */
    public const KAS_PER_PERTEMUAN = 2000;

    public const KATEGORI = [
        'kas_anggota'  => 'Kas anggota',
        'donasi'       => 'Donasi',
        'hasil_tampil' => 'Hasil pentas',
        'lainnya'      => 'Lainnya',
    ];

    protected $fillable = ['tanggal', 'kategori', 'kategori_lain', 'catatan', 'jumlah'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'jumlah' => 'integer'];
    }

    /** Kategori yang boleh diisi manual (kas anggota dicatat lewat dashboard) */
    public static function kategoriManual(): array
    {
        return Arr::except(self::KATEGORI, ['kas_anggota']);
    }

    public function getKategoriLabelAttribute(): string
    {
        if ($this->kategori === 'lainnya' && $this->kategori_lain) {
            return $this->kategori_lain;
        }

        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    /** Data untuk modal edit (dibaca JavaScript) */
    public function formData(): array
    {
        return [
            'id'            => $this->id,
            'tanggal'       => $this->tanggal?->format('Y-m-d'),
            'kategori'      => $this->kategori,
            'kategori_lain' => $this->kategori_lain,
            'catatan'       => $this->catatan,
            'jumlah'        => $this->jumlah,
        ];
    }

    public function aktivitasInfo(): array
    {
        return [
            'objek'   => 'pemasukan ' . $this->kategori_label . ' Rp' . number_format($this->jumlah, 0, ',', '.'),
            'tambah'  => 'Mencatat',
            'halaman' => 'keuangan',
        ];
    }
}