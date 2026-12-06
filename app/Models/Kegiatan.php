<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use MencatatAktivitas;

    public const KATEGORI = [
        'lomba'   => 'Lomba',
        'pentas'  => 'Pentas',
        'latihan' => 'Latihan',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'nama_kegiatan', 'kategori', 'kategori_lain', 'tanggal', 'deskripsi', 'foto',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    /** Jika "lainnya", tampilkan teks yang diketik sendiri */
    public function getKategoriLabelAttribute(): string
    {
        if ($this->kategori === 'lainnya' && $this->kategori_lain) {
            return $this->kategori_lain;
        }

        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    /** Data untuk modal edit & detail (dibaca JavaScript) */
    public function cardData(): array
    {
        $hitung = $this->pertemuan?->absensis->countBy('status') ?? collect();

        return [
            'id'             => $this->id,
            'nama_kegiatan'  => $this->nama_kegiatan,
            'kategori'       => $this->kategori,
            'kategori_lain'  => $this->kategori_lain,
            'kategori_label' => $this->kategori_label,
            'tanggal'        => $this->tanggal?->format('Y-m-d'),
            'tanggal_fmt'    => $this->tanggal?->translatedFormat('d F Y'),
            'deskripsi'      => $this->deskripsi,
            'foto_url'       => $this->foto_url,
            'peserta_ids'    => $this->anggotas->pluck('id')->all(),
            'kehadiran'      => collect(Absensi::STATUS)->keys()
                ->mapWithKeys(fn ($s) => [$s => $hitung[$s] ?? 0])
                ->all(),
        ];
    }

    public function pertemuan()
    {
        return $this->hasOne(Pertemuan::class);
    }

    public function anggotas()
    {
        return $this->belongsToMany(Anggota::class, 'kegiatan_anggota');
    }

    /** Peserta yang diabsen: yang dipilih, atau semua anggota jika kosong */
    public function pesertaAbsen()
    {
        $peserta = $this->anggotas()->orderBy('nama_panggung')->get();

        return $peserta->isNotEmpty() ? $peserta : Anggota::orderBy('nama_panggung')->get();
    }

    public function aktivitasInfo(): array
    {
        return [
            'objek'   => 'kegiatan: ' . $this->nama_kegiatan,
            'halaman' => 'kegiatan',
        ];
    }
}