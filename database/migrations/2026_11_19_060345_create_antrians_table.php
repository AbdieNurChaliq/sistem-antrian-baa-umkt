
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();

            // Nomor antrean, contoh: A-001
            $table->string('nomor_antrian')->unique();

            // Urutan mahasiswa mengambil antrean
            $table->unsignedBigInteger('urutan_masuk')->unique();

            // Waktu mahasiswa mengambil nomor
            $table->timestamp('waktu_ambil');

            // Status: Menunggu, Dipanggil, Selesai
            $table->enum('status', [
                'Menunggu',
                'Dipanggil',
                'Selesai'
            ])->default('Menunggu');

            // Waktu mulai dan selesai pelayanan
            $table->timestamp('waktu_dipanggil')->nullable();
            $table->timestamp('waktu_selesai')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};
