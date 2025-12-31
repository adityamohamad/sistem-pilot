<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_penerbangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pilot_id')->constrained('pilots')->onDelete('cascade');
            $table->string('kode_penerbangan');
            $table->string('tujuan');
            $table->dateTime('waktu_berangkat');
            $table->dateTime('waktu_tiba');
            $table->enum('status', ['dijadwalkan', 'berlangsung', 'selesai', 'dibatalkan'])->default('dijadwalkan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_penerbangan');
    }
};
