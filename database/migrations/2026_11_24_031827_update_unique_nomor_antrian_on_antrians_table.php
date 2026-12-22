<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antrians', function (Blueprint $table) {
            $table->dropUnique(['nomor_antrian']);
            $table->date('tanggal_antrian')->nullable();
        });

        // Mengisi tanggal untuk seluruh data antrean lama.
        DB::statement("
            UPDATE antrians
            SET tanggal_antrian = DATE(waktu_ambil)
        ");

        Schema::table('antrians', function (Blueprint $table) {
            $table->date('tanggal_antrian')->nullable(false)->change();

            $table->unique(
                ['tanggal_antrian', 'nomor_antrian'],
                'antrians_tanggal_nomor_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('antrians', function (Blueprint $table) {
            $table->dropUnique('antrians_tanggal_nomor_unique');
            $table->dropColumn('tanggal_antrian');
            $table->unique('nomor_antrian');
        });
    }
};
