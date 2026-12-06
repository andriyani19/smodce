<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    public const STATUS = [
        'hadir' => 'Hadir',
        'izin'  => 'Izin',
        'sakit' => 'Sakit',
        'alpa'  => 'Alpa',
    ];

    protected $fillable = ['pertemuan_id', 'anggota_id', 'status', 'catatan'];

    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class);
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}