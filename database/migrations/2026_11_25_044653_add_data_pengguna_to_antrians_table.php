<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antrians', function (Blueprint $table) {
            $table->string('jenis_pengguna')->nullable()->after('nomor_antrian');
            $table->string('nama')->nullable()->after('jenis_pengguna');
            $table->string('nim')->nullable()->after('nama');
            $table->text('keperluan')->nullable()->after('nim');
        });
    }

    public function down(): void
    {
        Schema::table('antrians', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_pengguna',
                'nama',
                'nim',
                'keperluan',
            ]);
        });
    }
};