
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - BAA UMKT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #123c78;
        }

        .main-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .number-active {
            font-size: 55px;
            font-weight: bold;
            color: #155eef;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
        }

        .queue-number {
            font-weight: bold;
            color: #155eef;
        }

        .table th {
            white-space: nowrap;
        }
    </style>
</head>

<body>


<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand fw-bold">
        BAA UMKT | Dashboard Petugas
    </span>

    <div class="d-flex gap-2">

        <a href="{{ route('history.index') }}"
           class="btn btn-outline-light">
            History Antrean
        </a>

        <form action="{{ route('petugas.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light">
                Logout
            </button>
        </form>

    </div>
</nav>

<div class="container py-4">

    <h3 class="fw-bold mb-1">Dashboard Petugas</h3>
    <p class="text-secondary">
        Sistem Antrian Pelayanan BAA UMKT
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card stat-card p-3">
                <p class="text-secondary mb-1">Sedang Menunggu</p>
                <h2 class="fw-bold">{{ $jumlahMenunggu }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-3">
                <p class="text-secondary mb-1">Sudah Selesai</p>
                <h2 class="fw-bold">{{ $jumlahSelesai }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-3">
                <p class="text-secondary mb-1">Tanggal</p>
                <h5 class="fw-bold">{{ now()->translatedFormat('d F Y') }}</h5>
            </div>
        </div>

    </div>

    <!-- ANTREAN AKTIF -->
    <div class="card main-card p-4 mb-4 text-center">

        <h5 class="text-secondary">NOMOR SEDANG DILAYANI</h5>

        @if ($antrianAktif)

            <div class="number-active">
                {{ $antrianAktif->nomor_antrian }}
            </div>

            <div class="mt-3 text-start mx-auto" style="max-width: 500px;">

                <p>
                    <strong>Nama:</strong>
                    {{ $antrianAktif->nama ?? '-' }}
                </p>

                <p>
                    <strong>Jenis Pengguna:</strong>
                    {{ $antrianAktif->jenis_pengguna ?? '-' }}
                </p>

                <p>
                    <strong>NIM:</strong>
                    {{ $antrianAktif->nim ?? '-' }}
                </p>

                <p>
                    <strong>Keperluan:</strong>
                    {{ $antrianAktif->keperluan ?? '-' }}
                </p>

            </div>

            <p class="text-secondary">
                Antrean sedang dalam proses pelayanan.
            </p>

            <form action="{{ route('antrian.selesai') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success btn-lg mt-2">
                    Selesaikan Pelayanan
                </button>
            </form>

        @else

            <div class="number-active">---</div>

            <p class="text-secondary">
                Belum ada antrean yang dipanggil.
            </p>

        @endif

        <form action="{{ route('antrian.panggil') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg mt-3">
                Panggil Berikutnya
            </button>
        </form>

    </div>

    <!-- DAFTAR ANTREAN -->
    <div class="card main-card p-4">

        <h5 class="fw-bold mb-3">Daftar Antrean Menunggu</h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nomor Antrean</th>
                        <th>Nama</th>
                        <th>Jenis Pengguna</th>
                        <th>NIM</th>
                        <th>Keperluan</th>
                        <th>Waktu Ambil</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($daftarAntrian as $index => $antrian)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td class="queue-number">
                                {{ $antrian->nomor_antrian }}
                            </td>

                            <td>
                                {{ $antrian->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $antrian->jenis_pengguna ?? '-' }}
                            </td>

                            <td>
                                {{ $antrian->nim ?? '-' }}
                            </td>

                            <td style="min-width: 200px;">
                                {{ $antrian->keperluan ?? '-' }}
                            </td>

                            <td>
                                {{ $antrian->waktu_ambil
                                    ? $antrian->waktu_ambil->format('H:i:s')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $antrian->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">
                                Belum ada antrean yang menunggu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
