<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemasukans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kategori', 20);                  // kas_anggota, donasi, hasil_tampil, lainnya
            $table->string('kategori_lain', 50)->nullable(); // diisi jika kategori = lainnya
            $table->string('catatan', 150)->nullable();
            $table->unsignedBigInteger('jumlah');
            $table->timestamps();
        });

        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kategori', 20);
            $table->string('kategori_lain', 50)->nullable();
            $table->string('catatan', 150)->nullable();
            $table->unsignedBigInteger('jumlah');
            $table->timestamps();
        });

        Schema::create('kas_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertemuan_id')->constrained('pertemuans')->cascadeOnDelete();
            $table->foreignId('anggota_id')->constrained('anggotas')->cascadeOnDelete();
            $table->foreignId('pemasukan_id')->constrained('pemasukans')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['pertemuan_id', 'anggota_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_pembayarans');
        Schema::dropIfExists('pengeluarans');
        Schema::dropIfExists('pemasukans');
    }
};