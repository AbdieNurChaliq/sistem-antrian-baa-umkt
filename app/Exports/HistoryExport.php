<?php

namespace App\Exports;

use App\Models\Antrian;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class HistoryExport implements FromCollection, WithHeadings, WithMapping
{
    protected int $bulan;
    protected int $tahun;

    public function __construct(int $bulan, int $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function collection(): Collection
    {
        return Antrian::whereMonth('tanggal_antrian', $this->bulan)
            ->whereYear('tanggal_antrian', $this->tahun)
            ->orderBy('tanggal_antrian')
            ->orderBy('urutan_masuk')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Antrean',
            'Tanggal Antrean',
            'Nama Pengguna',
            'Jenis Pengguna',
            'NIM',
            'Keperluan',
            'Waktu Pengambilan',
            'Status',
            'Waktu Dipanggil',
            'Waktu Selesai',
        ];
    }

    public function map($antrian): array
    {
        return [
            $antrian->nomor_antrian,
            $antrian->tanggal_antrian?->format('d-m-Y'),
            $antrian->nama,
            $antrian->jenis_pengguna,
            $antrian->nim,
            $antrian->keperluan,
            $antrian->waktu_ambil?->format('d-m-Y H:i:s'),
            $antrian->status,
            $antrian->waktu_dipanggil?->format('d-m-Y H:i:s'),
            $antrian->waktu_selesai?->format('d-m-Y H:i:s'),
        ];
    }
}
