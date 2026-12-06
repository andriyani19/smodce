<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan_anggota', function (Blueprint $table) {
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->foreignId('anggota_id')->constrained('anggotas')->cascadeOnDelete();
            $table->primary(['kegiatan_id', 'anggota_id']);
        });

        Schema::create('pertemuans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 10)->default('rutin'); // rutin | kegiatan
            $table->date('tanggal');
            $table->foreignId('kegiatan_id')->nullable()->unique()
                  ->constrained('kegiatans')->cascadeOnDelete();
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });

        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertemuan_id')->constrained('pertemuans')->cascadeOnDelete();
            $table->foreignId('anggota_id')->constrained('anggotas')->cascadeOnDelete();
            $table->string('status', 10); // hadir, izin, sakit, alpa
            $table->string('catatan', 150)->nullable();
            $table->timestamps();

            $table->unique(['pertemuan_id', 'anggota_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_anggota');
        Schema::dropIfExists('absensis');
        Schema::dropIfExists('pertemuans');
    }
};