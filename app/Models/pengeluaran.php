<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use MencatatAktivitas;

    public const KATEGORI = [
        'event'    => 'Event',
        'kegiatan' => 'Kegiatan',
        'lomba'    => 'Lomba',
        'lainnya'  => 'Lainnya',
    ];

    protected $fillable = ['tanggal', 'kategori', 'kategori_lain', 'catatan', 'jumlah'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'jumlah' => 'integer'];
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
            'objek'   => 'pengeluaran ' . $this->kategori_label . ' Rp' . number_format($this->jumlah, 0, ',', '.'),
            'tambah'  => 'Mencatat',
            'halaman' => 'keuangan',
        ];
    }
}