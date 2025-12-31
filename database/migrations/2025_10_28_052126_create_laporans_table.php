<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pilot_id');
            $table->unsignedBigInteger('jadwal_id');
            $table->text('isi_laporan');
            $table->dateTime('tanggal');
            $table->timestamps();

            // Relasi ke tabel pilot dan jadwal (opsional)
            $table->foreign('pilot_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('jadwal_id')->references('id')->on('jadwal_penerbangan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
