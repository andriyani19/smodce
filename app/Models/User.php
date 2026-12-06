<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_LABELS = [
        'ketua'       => 'Ketua',
        'wakil_ketua' => 'Wakil Ketua',
        'sekretaris'  => 'Sekretaris',
        'bendahara'   => 'Bendahara',
    ];

        public const DASHBOARD_ROUTES = [
        'admin'       => 'admin.dashboard',
        'sekretaris'  => 'sekretaris.dashboard',
        'bendahara'   => 'bendahara.dashboard',
        'ketua'       => 'ketua.dashboard',
        'wakil_ketua' => 'ketua.dashboard',
    ];

    public function dashboardUrl(): ?string
    {
        $route = self::DASHBOARD_ROUTES[$this->role] ?? null;

        return $route ? route($route) : null;
    }

    protected $fillable = ['name', 'email', 'role', 'foto', 'anggota_id', 'password', 'must_change_password'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'must_change_password' => 'boolean'];
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role] ?? ucfirst($this->role);
    }

    /** Hanya pengurus (bukan admin), urut sesuai jabatan */
    public function scopePengurus(Builder $query): Builder
    {
        return $query->where('role', '!=', 'admin')
            ->orderByRaw("FIELD(role,'ketua','wakil_ketua','sekretaris','bendahara')")
            ->orderBy('name');
    }
}