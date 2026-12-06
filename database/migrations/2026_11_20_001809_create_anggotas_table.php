<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nama_panggung');
            $table->date('tanggal_lahir');
            $table->string('instagram')->nullable();
            $table->string('role_model_1')->nullable();
            $table->string('role_model_2')->nullable();
            $table->string('emoji', 16)->nullable();
            $table->string('quotes')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};