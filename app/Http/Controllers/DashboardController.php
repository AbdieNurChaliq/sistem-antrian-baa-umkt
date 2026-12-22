<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\CounterAntrianHarian;
use App\Models\RiwayatPanggilan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Menampilkan dashboard petugas.
    public function index()
    {
        $tanggalHariIni = now()->toDateString();

        $daftarAntrian = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
            ->where('status', 'Menunggu')
            ->orderBy('urutan_masuk', 'asc')
            ->get();

        $antrianAktif = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
            ->where('status', 'Dipanggil')
            ->orderBy('waktu_dipanggil', 'asc')
            ->first();

        $jumlahMenunggu = $daftarAntrian->count();

        $jumlahSelesai = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
            ->where('status', 'Selesai')
            ->count();

        return view('dashboard', compact(
            'daftarAntrian',
            'antrianAktif',
            'jumlahMenunggu',
            'jumlahSelesai'
        ));
    }

    // Memanggil antrean berikutnya menggunakan FIFO.
    public function panggilBerikutnya()
    {
        $hasil = DB::transaction(function () {
            $tanggalHariIni = now()->toDateString();

            $counter = CounterAntrianHarian::where(
                'tanggal',
                $tanggalHariIni
            )->lockForUpdate()->first();

            if (!$counter) {
                return 'kosong';
            }

            $antrianAktif = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
                ->where('status', 'Dipanggil')
                ->lockForUpdate()
                ->first();

            if ($antrianAktif) {
                return 'aktif';
            }

            $antrian = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
                ->where('status', 'Menunggu')
                ->orderBy('urutan_masuk', 'asc')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return 'kosong';
            }

            $antrian->update([
                'status' => 'Dipanggil',
                'waktu_dipanggil' => now(),
            ]);

            RiwayatPanggilan::create([
                'antrian_id' => $antrian->id,
                'jenis_peristiwa' => 'Panggil Antrean',
                'keterangan' => 'Nomor antrean ' . $antrian->nomor_antrian . ' dipanggil',
                'waktu_peristiwa' => now(),
            ]);

            return 'berhasil';
        });

        if ($hasil === 'aktif') {
            return redirect()->route('dashboard')
                ->with('error', 'Masih ada antrean yang sedang dilayani.');
        }

        if ($hasil === 'kosong') {
            return redirect()->route('dashboard')
                ->with('error', 'Tidak ada antrean yang menunggu.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Antrean berikutnya berhasil dipanggil.');
    }

    // Menyelesaikan pelayanan antrean aktif.
    public function selesaikanPelayanan()
    {
        $hasil = DB::transaction(function () {
            $tanggalHariIni = now()->toDateString();

            $counter = CounterAntrianHarian::where(
                'tanggal',
                $tanggalHariIni
            )->lockForUpdate()->first();

            if (!$counter) {
                return 'kosong';
            }

            $antrian = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
                ->where('status', 'Dipanggil')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return 'kosong';
            }

            $antrian->update([
                'status' => 'Selesai',
                'waktu_selesai' => now(),
            ]);

            RiwayatPanggilan::create([
                'antrian_id' => $antrian->id,
                'jenis_peristiwa' => 'Selesai Pelayanan',
                'keterangan' => 'Pelayanan nomor antrean ' . $antrian->nomor_antrian . ' telah selesai',
                'waktu_peristiwa' => now(),
            ]);

            return 'berhasil';
        });

        if ($hasil === 'kosong') {
            return redirect()->route('dashboard')
                ->with('error', 'Tidak ada antrean yang sedang dilayani.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Pelayanan antrean berhasil diselesaikan.');
    }

    // API untuk tombol PANGGIL pada ESP32.
    public function apiPanggilBerikutnya()
    {
        $hasil = DB::transaction(function () {
            $tanggalHariIni = now()->toDateString();

            $counter = CounterAntrianHarian::where(
                'tanggal',
                $tanggalHariIni
            )->lockForUpdate()->first();

            if (!$counter) {
                return ['hasil' => 'kosong'];
            }

            $antrianAktif = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
                ->where('status', 'Dipanggil')
                ->lockForUpdate()
                ->first();

            if ($antrianAktif) {
                return ['hasil' => 'aktif'];
            }

            $antrian = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
                ->where('status', 'Menunggu')
                ->orderBy('urutan_masuk', 'asc')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return ['hasil' => 'kosong'];
            }

            $antrian->update([
                'status' => 'Dipanggil',
                'waktu_dipanggil' => now(),
            ]);

            RiwayatPanggilan::create([
                'antrian_id' => $antrian->id,
                'jenis_peristiwa' => 'Panggil Antrean',
                'keterangan' => 'Nomor antrean ' . $antrian->nomor_antrian . ' dipanggil melalui ESP32',
                'waktu_peristiwa' => now(),
            ]);

            return [
                'hasil' => 'berhasil',
                'antrian' => $antrian,
            ];
        });

        if ($hasil['hasil'] === 'aktif') {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Masih ada antrean yang sedang dilayani.',
            ], 409);
        }

        if ($hasil['hasil'] === 'kosong') {
            return response()->json([
                'status' => 'kosong',
                'pesan' => 'Tidak ada antrean yang menunggu.',
            ], 404);
        }

        return response()->json([
            'status' => 'Dipanggil',
            'nomor_antrian' => $hasil['antrian']->nomor_antrian,
            'waktu_dipanggil' => $hasil['antrian']->waktu_dipanggil,
        ]);
    }

    // API untuk tombol SELESAI pada ESP32.
    public function apiSelesaikanPelayanan()
    {
        $hasil = DB::transaction(function () {
            $tanggalHariIni = now()->toDateString();

            $counter = CounterAntrianHarian::where(
                'tanggal',
                $tanggalHariIni
            )->lockForUpdate()->first();

            if (!$counter) {
                return null;
            }

            $antrian = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
                ->where('status', 'Dipanggil')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return null;
            }

            $antrian->update([
                'status' => 'Selesai',
                'waktu_selesai' => now(),
            ]);

            RiwayatPanggilan::create([
                'antrian_id' => $antrian->id,
                'jenis_peristiwa' => 'Selesai Pelayanan',
                'keterangan' => 'Pelayanan nomor antrean ' . $antrian->nomor_antrian . ' diselesaikan melalui ESP32',
                'waktu_peristiwa' => now(),
            ]);

            return $antrian;
        });

        if (!$hasil) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Tidak ada antrean yang sedang dilayani.',
            ], 404);
        }

        return response()->json([
            'status' => 'Selesai',
            'nomor_antrian' => $hasil->nomor_antrian,
            'pesan' => 'Pelayanan berhasil diselesaikan.',
        ]);
    }

    // Mengirim status antrean ke perangkat ESP32.
    public function statusPerangkat()
    {
        $tanggalHariIni = now()->toDateString();

        $antrianAktif = Antrian::whereDate(
            'waktu_ambil',
            $tanggalHariIni
        )
            ->where('status', 'Dipanggil')
            ->orderBy('waktu_dipanggil', 'asc')
            ->first();

        if (!$antrianAktif) {
            return response()->json([
                'status' => 'kosong',
                'nomor_antrian' => null,
                'waktu_dipanggil' => null,
            ]);
        }

        return response()->json([
            'status' => 'Dipanggil',
            'nomor_antrian' => $antrianAktif->nomor_antrian,
            'waktu_dipanggil' => $antrianAktif->waktu_dipanggil,
        ]);
    }

    // API informasi antrean untuk halaman pengguna.
    public function informasiAntrian()
    {
        $tanggalHariIni = now()->toDateString();

        $antrianAktif = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
            ->where('status', 'Dipanggil')
            ->orderBy('waktu_dipanggil', 'asc')
            ->first();

        $jumlahMenunggu = Antrian::whereDate('waktu_ambil', $tanggalHariIni)
            ->where('status', 'Menunggu')
            ->count();

        return response()->json([
            'nomor_sedang_dilayani' => $antrianAktif
                ? $antrianAktif->nomor_antrian
                : 'Belum ada',

            'jumlah_menunggu' => $jumlahMenunggu,
        ]);
    }
}
