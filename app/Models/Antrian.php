<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Antrian extends Model
{
    protected $table = 'antrians';

    protected $fillable = [
        'nomor_antrian',
        'jenis_pengguna',
        'nama',
        'nim',
        'keperluan',
        'urutan_masuk',
        'tanggal_antrian',
        'waktu_ambil',
        'status',
        'waktu_dipanggil',
        'waktu_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_antrian' => 'date',
            'waktu_ambil' => 'datetime',
            'waktu_dipanggil' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public function riwayatPanggilans(): HasMany
    {
        return $this->hasMany(RiwayatPanggilan::class);
    }
}