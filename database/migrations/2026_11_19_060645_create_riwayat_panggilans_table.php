<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_panggilans', function (Blueprint $table) {
            $table->id();

            // Hubungan dengan tabel antrians
            $table->foreignId('antrian_id')
                ->nullable()
                ->constrained('antrians')
                ->nullOnDelete();

            // Jenis peristiwa yang terjadi
            $table->string('jenis_peristiwa');

            // Keterangan tambahan
            $table->text('keterangan')->nullable();

            // Waktu terjadinya peristiwa
            $table->timestamp('waktu_peristiwa');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_panggilans');
    }
};
