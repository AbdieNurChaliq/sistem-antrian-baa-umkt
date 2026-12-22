<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounterAntrianHarian extends Model
{
    protected $table = 'counter_antrian_harians';

    protected $fillable = [
        'tanggal',
        'nomor_terakhir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
