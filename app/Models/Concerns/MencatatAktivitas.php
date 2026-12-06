<?php

namespace App\Models\Concerns;

use App\Models\Aktivitas;

trait MencatatAktivitas
{
    public static function bootMencatatAktivitas(): void
    {
        static::created(fn ($m) => $m->catatAktivitas('created'));
        static::updated(fn ($m) => $m->catatAktivitas('updated'));
        static::deleted(fn ($m) => $m->catatAktivitas('deleted'));
    }

    protected function catatAktivitas(string $event): void
    {
        $user = auth()->user();

        // hanya aktivitas sekretaris dan bendahara
        if (! $user || ! in_array($user->role, ['sekretaris', 'bendahara'], true)) {
            return;
        }

        $info = $this->aktivitasInfo();
        $kata = [
            'created' => $info['tambah'] ?? 'Menambah',
            'updated' => 'Mengubah',
            'deleted' => 'Menghapus',
        ][$event];

        Aktivitas::create([
            'user_id'   => $user->id,
            'role'      => $user->role,
            'deskripsi' => $kata . ' ' . $info['objek'],
            'halaman'   => $info['halaman'] ?? null,
        ]);
    }
}