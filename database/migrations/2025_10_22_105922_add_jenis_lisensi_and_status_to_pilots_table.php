<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pilots', function (Blueprint $table) {
            if (!Schema::hasColumn('pilots', 'jenis_lisensi')) {
                $table->string('jenis_lisensi')->nullable()->after('license_number');
            }

            if (!Schema::hasColumn('pilots', 'status')) {
                $table->enum('status', ['aktif', 'tidak aktif'])->default('aktif')->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pilots', function (Blueprint $table) {
            $table->dropColumn(['jenis_lisensi', 'status']);
        });
    }
};
