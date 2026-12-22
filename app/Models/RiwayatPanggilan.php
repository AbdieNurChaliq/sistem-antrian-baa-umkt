<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPanggilan extends Model
{
    protected $table = 'riwayat_panggilans';

    protected $fillable = [
        'antrian_id',
        'jenis_peristiwa',
        'keterangan',
        'waktu_peristiwa',
    ];

    protected function casts(): array
    {
        return [
            'waktu_peristiwa' => 'datetime',
        ];
    }

    public function antrian(): BelongsTo
    {
        return $this->belongsTo(Antrian::class);
    }
}
