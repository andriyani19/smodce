<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    use MencatatAktivitas;

    protected $table = 'dokumentasis';

    protected $fillable = ['nama', 'file', 'tipe'];

    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->file);
    }

    public function getIsVideoAttribute(): bool
    {
        return $this->tipe === 'video';
    }

    /** Data untuk modal edit & pratinjau (dibaca JavaScript) */
    public function cardData(): array
    {
        return [
            'id'       => $this->id,
            'nama'     => $this->nama,
            'tipe'     => $this->tipe,
            'file_url' => $this->file_url,
        ];
    }

    public function aktivitasInfo(): array
    {
        return [
            'objek'   => 'dokumentasi: ' . $this->nama,
            'halaman' => 'dokumentasi',
        ];
    }
}