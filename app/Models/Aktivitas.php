<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class Aktivitas extends Model
{
    protected $table = 'aktivitas';

    protected $fillable = ['user_id', 'role', 'deskripsi', 'halaman'];

    /** Halaman ketua yang bisa dibuka dari detail aktivitas (tambah seiring halaman dibuat) */
    public const HALAMAN = [
        'anggota'  => 'ketua.anggota.index',
        'kegiatan' => 'ketua.kegiatan.index',
        'keuangan' => 'ketua.keuangan.index',
        'absensi'  => 'ketua.absensi.index',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return User::ROLE_LABELS[$this->role] ?? ucfirst($this->role);
    }

    public function getHalamanUrlAttribute(): ?string
    {
        $route = self::HALAMAN[$this->halaman] ?? null;

        return $route && Route::has($route) ? route($route) : null;
    }
}