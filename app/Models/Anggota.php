<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use MencatatAktivitas;

    protected $fillable = [
        'nama_lengkap', 'nama_panggung', 'tanggal_lahir', 'instagram',
        'role_model_1', 'role_model_2', 'emoji', 'quotes', 'foto',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    public function getKodeAttribute(): string
    {
        return 'SMD-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    /** Data untuk modal edit & kartu detail (dibaca JavaScript) */
    public function cardData(): array
    {
        return [
            'id'                => $this->id,
            'nama_lengkap'      => $this->nama_lengkap,
            'nama_panggung'     => $this->nama_panggung,
            'tanggal_lahir'     => $this->tanggal_lahir?->format('Y-m-d'),
            'tanggal_lahir_fmt' => $this->tanggal_lahir?->translatedFormat('d F Y'),
            'instagram'         => $this->instagram,
            'role_model_1'      => $this->role_model_1,
            'role_model_2'      => $this->role_model_2,
            'emoji'             => $this->emoji,
            'quotes'            => $this->quotes,
            'foto_url'          => $this->foto_url,
            'kode'              => $this->kode,
        ];
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function aktivitasInfo(): array
    {
        return [
            'objek'   => 'data anggota: ' . $this->nama_panggung,
            'halaman' => 'anggota',
        ];
    }
}