<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Exports\HistoryExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class HistoryController extends Controller
{
    // Menampilkan halaman history antrean.
    public function index(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        // Validasi bulan dan tahun.
        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        // Mengambil data antrean berdasarkan bulan dan tahun.
        $daftarAntrian = Antrian::whereMonth('tanggal_antrian', $bulan)
            ->whereYear('tanggal_antrian', $tahun)
            ->orderBy('tanggal_antrian')
            ->orderBy('urutan_masuk')
            ->paginate(15)
            ->withQueryString();

        // Menghitung jumlah antrean berdasarkan status.
        $totalAntrian = Antrian::whereMonth('tanggal_antrian', $bulan)
            ->whereYear('tanggal_antrian', $tahun);

        $ringkasan = [
            'total' => (clone $totalAntrian)->count(),
            'selesai' => (clone $totalAntrian)->where('status', 'Selesai')->count(),
            'dipanggil' => (clone $totalAntrian)->where('status', 'Dipanggil')->count(),
            'menunggu' => (clone $totalAntrian)->where('status', 'Menunggu')->count(),
        ];

        return view('history.index', compact(
            'daftarAntrian',
            'bulan',
            'tahun',
            'ringkasan'
        ));
    }

    // Mengunduh history antrean dalam format Excel.
    public function export(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            abort(400, 'Bulan tidak valid.');
        }

        if ($tahun < 2020 || $tahun > 2100) {
            abort(400, 'Tahun tidak valid.');
        }

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $namaFile = 'History_Antrean_BAA_'
            . $namaBulan[$bulan] . '_' . $tahun . '.xlsx';

        return Excel::download(
            new HistoryExport($bulan, $tahun),
            $namaFile
        );
    }
}
