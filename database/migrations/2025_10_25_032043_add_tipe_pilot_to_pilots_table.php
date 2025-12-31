<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pilots', function (Blueprint $table) {
            // Tambahkan kolom tipe_pilot setelah jenis_lisensi
            $table->enum('tipe_pilot', ['pesawat', 'helikopter'])->default('pesawat')->after('jenis_lisensi');
        });
    }

    public function down(): void
    {
        Schema::table('pilots', function (Blueprint $table) {
            $table->dropColumn('tipe_pilot');
        });
    }
};
