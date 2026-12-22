<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\CounterAntrianHarian;
use App\Models\RiwayatPanggilan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    public function ambilNomor(Request $request)
    {
        // Validasi data pengguna
        $data = $request->validate([
            'jenis_pengguna' => 'required|in:Mahasiswa,Dosen,Umum',
            'nama' => 'required|string|max:255',
            'nim' => 'nullable|string|max:50',
            'keperluan' => 'required|string|max:1000',
        ]);

        // NIM wajib untuk mahasiswa
        if ($data['jenis_pengguna'] === 'Mahasiswa') {
            $request->validate([
                'nim' => 'required|string|max:50',
            ]);
        } else {
            $data['nim'] = null;
        }

        $hasil = DB::transaction(function () use ($data) {

            $tanggalHariIni = now()->toDateString();

            // Membuat atau mengambil counter hari ini
            DB::table('counter_antrian_harians')->insertOrIgnore([
                'tanggal' => $tanggalHariIni,
                'nomor_terakhir' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Mengunci counter agar nomor tidak ganda
            $counter = CounterAntrianHarian::where(
                'tanggal',
                $tanggalHariIni
            )->lockForUpdate()->firstOrFail();

            // Menentukan nomor berikutnya
            $nomorBerikutnya = $counter->nomor_terakhir + 1;

            $counter->update([
                'nomor_terakhir' => $nomorBerikutnya,
            ]);

            // Membuat nomor antrean
            $nomorAntrian = 'A-' . str_pad(
                $nomorBerikutnya,
                3,
                '0',
                STR_PAD_LEFT
            );

            // Menentukan urutan masuk secara global
            $urutanMasuk = (Antrian::max('urutan_masuk') ?? 0) + 1;

            // Menyimpan data antrean dan pengguna
            $antrian = Antrian::create([
                'nomor_antrian' => $nomorAntrian,
                'jenis_pengguna' => $data['jenis_pengguna'],
                'nama' => $data['nama'],
                'nim' => $data['nim'],
                'keperluan' => $data['keperluan'],
                'urutan_masuk' => $urutanMasuk,
                'tanggal_antrian' => $tanggalHariIni,
                'waktu_ambil' => now(),
                'status' => 'Menunggu',
            ]);

            // Mencatat riwayat pengambilan nomor
            RiwayatPanggilan::create([
                'antrian_id' => $antrian->id,
                'jenis_peristiwa' => 'Ambil Nomor',
                'keterangan' => $data['jenis_pengguna']
                    . ' mengambil nomor antrean '
                    . $nomorAntrian,
                'waktu_peristiwa' => now(),
            ]);

            return $antrian;
        });

        // Menyimpan nomor antrean ke session pengguna
        session([
            'nomor_antrian' => $hasil->nomor_antrian,
        ]);

        return redirect('/')
            ->with('success', 'Nomor antrean berhasil diambil!')
            ->with('nomor_antrian', $hasil->nomor_antrian);
    }

    // Memeriksa status antrean pengguna berdasarkan nomor antrean
    public function statusPengguna(Request $request)
    {
        // Mengambil nomor antrean dari URL
        $nomorAntrian = $request->query('nomor');

        if (!$nomorAntrian) {
            return response()->json([
                'status' => 'Tidak ditemukan',
            ], 404);
        }

        // Mencari antrean hari ini berdasarkan nomor
        $antrian = Antrian::where('nomor_antrian', $nomorAntrian)
            ->whereDate('tanggal_antrian', today())
            ->first();

        if (!$antrian) {
            return response()->json([
                'status' => 'Tidak ditemukan',
            ], 404);
        }

        // Mengirim data status antrean
        return response()->json([
            'nomor_antrian' => $antrian->nomor_antrian,
            'nama' => $antrian->nama,
            'keperluan' => $antrian->keperluan,
            'status' => $antrian->status,
        ]);
    }
}