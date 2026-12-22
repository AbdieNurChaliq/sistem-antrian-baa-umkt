
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Antrean - BAA UMKT</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263445;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 7px;
            font-size: 25px;
        }

        .subtitle {
            color: #64748b;
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-back {
            background: #64748b;
            color: white;
        }

        .btn-excel {
            background: #16834a;
            color: white;
        }

        .btn-filter {
            background: #2459a6;
            color: white;
        }

        .filter-card, .table-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .filter-form {
            display: flex;
            gap: 12px;
            align-items: end;
            flex-wrap: wrap;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 13px;
        }

        select, input {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            min-width: 140px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: white;
            padding: 18px;
            border-radius: 9px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .summary-card p {
            margin: 0 0 10px;
            color: #64748b;
            font-size: 13px;
        }

        .summary-card h2 {
            margin: 0;
            font-size: 27px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .dipanggil {
            background: #dbeafe;
            color: #1e40af;
        }

        .selesai {
            background: #dcfce7;
            color: #166534;
        }

        .pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    margin-top: 22px;
    flex-wrap: wrap;
}

.pagination a,
.pagination span {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    border: 1px solid #dbe3ed;
    border-radius: 8px;
    background: #ffffff;
    color: #334155;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.pagination a:hover {
    background: #2459a6;
    color: #ffffff;
    border-color: #2459a6;
}

.pagination .active {
    background: #2459a6;
    color: #ffffff;
    border-color: #2459a6;
}

.pagination .disabled {
    color: #a0aab8;
    background: #f8fafc;
    cursor: not-allowed;
}

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>History Antrean</h1>
            <p class="subtitle">
                Biro Administrasi Akademik (BAA) UMKT
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-back">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="filter-card">
        <form action="{{ route('history.index') }}" method="GET"
              class="filter-form">

            <div class="form-group">
                <label for="bulan">Bulan</label>
                <select name="bulan" id="bulan">
                    @foreach([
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
                        12 => 'Desember'
                    ] as $angka => $nama)
                        <option value="{{ $angka }}"
                            {{ $bulan == $angka ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tahun">Tahun</label>
                <input type="number" name="tahun" id="tahun"
                       value="{{ $tahun }}" min="2020" max="2100">
            </div>

            <button type="submit" class="btn btn-filter">
                Tampilkan
            </button>

            <a href="{{ route('history.export', [
                'bulan' => $bulan,
                'tahun' => $tahun
            ]) }}" class="btn btn-excel">
                Download Excel
            </a>

        </form>
    </div>

    <div class="summary">
        <div class="summary-card">
            <p>Total Antrean</p>
            <h2>{{ $ringkasan['total'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Selesai</p>
            <h2>{{ $ringkasan['selesai'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Dipanggil</p>
            <h2>{{ $ringkasan['dipanggil'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Menunggu</p>
            <h2>{{ $ringkasan['menunggu'] }}</h2>
        </div>
    </div>

    <div class="table-card">
        <h3>Daftar Riwayat Antrean</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Antrean</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Jenis Pengguna</th>
                        <th>NIM</th>
                        <th>Keperluan</th>
                        <th>Waktu Pengambilan</th>
                        <th>Status</th>
                        <th>Waktu Dipanggil</th>
                        <th>Waktu Selesai</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($daftarAntrian as $index => $antrian)
                        <tr>
                            <td>{{ $daftarAntrian->firstItem() + $index }}</td>
                            <td><strong>{{ $antrian->nomor_antrian }}</strong></td>
                            <td>{{ $antrian->tanggal_antrian?->format('d-m-Y') }}</td>
                            <td>{{ $antrian->nama }}</td>
                            <td>{{ $antrian->jenis_pengguna }}</td>
                            <td>{{ $antrian->nim ?: '-' }}</td>
                            <td>{{ $antrian->keperluan }}</td>
                            <td>{{ $antrian->waktu_ambil?->format('H:i:s') }}</td>
                            <td>
                                <span class="status {{ strtolower($antrian->status) }}">
                                    {{ $antrian->status }}
                                </span>
                            </td>
                            <td>
                                {{ $antrian->waktu_dipanggil?->format('H:i:s') ?? '-' }}
                            </td>
                            <td>
                                {{ $antrian->waktu_selesai?->format('H:i:s') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="empty">
                                Belum ada data antrean pada bulan dan tahun ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">

    {{-- Tombol Sebelumnya --}}
    @if ($daftarAntrian->onFirstPage())
        <span class="disabled">‹</span>
    @else
        <a href="{{ $daftarAntrian->previousPageUrl() }}">‹</a>
    @endif

    {{-- Nomor Halaman --}}
    @for ($i = 1; $i <= $daftarAntrian->lastPage(); $i++)
        @if ($i == $daftarAntrian->currentPage())
            <span class="active">{{ $i }}</span>
        @else
            <a href="{{ $daftarAntrian->url($i) }}">{{ $i }}</a>
        @endif
    @endfor

    {{-- Tombol Berikutnya --}}
    @if ($daftarAntrian->hasMorePages())
        <a href="{{ $daftarAntrian->nextPageUrl() }}">›</a>
    @else
        <span class="disabled">›</span>
    @endif

</div>

</div>
</body>
</html>
