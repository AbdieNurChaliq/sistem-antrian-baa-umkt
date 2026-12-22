
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Antrian BAA UMKT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #263445;
        }

        .navbar, footer {
            background: #123b68;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
            border-radius: 50%;
             background: white;

        }

        .hero {
            background: linear-gradient(120deg, #123b68, #2876b8);
            color: white;
            border-radius: 18px;
            padding: 45px 30px;
        }

        .info-card, .status-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .queue-number {
            font-size: 46px;
            font-weight: 700;
            color: #123b68;
        }

        .status-number {
            font-size: clamp(40px, 10vw, 65px);
            font-weight: bold;
            color: #123b68;
            overflow-wrap: break-word;
        }

        .section-title {
            color: #123b68;
            font-weight: 700;
        }

        .form-box {
            background: white;
            color: #263445;
            padding: 25px;
            border-radius: 15px;
            margin-top: 25px;
        }

        footer {
            color: white;
        }

        @media (max-width: 576px) {
            .hero {
                padding: 30px 18px;
            }

            .form-box {
                padding: 18px;
            }

            .queue-number {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container py-2">

        <a class="navbar-brand d-flex align-items-center gap-3" href="#">
            <img
                src="{{ asset('images/logo.umkt.png') }}"
                alt="logo.umkt"
                class="brand-logo"
            >

            <div>
                <div class="fw-bold">BAA UMKT</div>
                <small>
                    Universitas Muhammadiyah Kalimantan Timur
                </small>
            </div>
        </a>

        <span class="text-white small">
            Sistem Antrian Pelayanan
        </span>

    </div>
</nav>

<!-- NOTIFIKASI -->
<div class="container mt-4">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang Anda masukkan:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

</div>

<!-- STATUS ANTREAN PENGGUNA -->
<div class="container mt-3 d-none" id="kartuStatusAntrian">

    <div class="card status-card p-4 text-center">

        <p class="text-secondary mb-2">
            NOMOR ANTREAN ANDA
        </p>

        <div class="status-number" id="nomorAnda">
            -
        </div>

        <div class="mt-3">
            <span id="badgeStatus" class="badge bg-warning text-dark fs-6">
                Memuat status...
            </span>
        </div>

        <!-- NOTIFIKASI DIPANGGIL -->
        <div id="notifikasiDipanggil"
             class="alert alert-primary mt-4 d-none">

            <h4 class="fw-bold">
                Nomor Anda Sedang Dipanggil!
            </h4>

            <p class="mb-0">
                Silakan menuju loket pelayanan BAA UMKT.
            </p>
        </div>

        <!-- NOTIFIKASI SELESAI -->
        <div id="notifikasiSelesai"
             class="alert alert-success mt-4 d-none">

            <h5 class="fw-bold">
                Pelayanan Anda Telah Selesai
            </h5>

            <p class="mb-0">
                Terima kasih telah menggunakan layanan BAA UMKT.
            </p>
        </div>

        <!-- INFORMASI PENGGUNA -->
        <div class="row text-start mt-4">

            <div class="col-md-6 mb-2">
                <strong>Nama:</strong>
                <span id="namaAnda">-</span>
            </div>

            <div class="col-md-6 mb-2">
                <strong>Keperluan:</strong>
                <span id="keperluanAnda">-</span>
            </div>

        </div>

        <p id="pesanStatus" class="text-secondary mt-3 mb-0">
            Memuat informasi antrean...
        </p>

        <small class="text-secondary mt-3">
            Status diperbarui secara otomatis.
        </small>

    </div>
</div>

<!-- KONTEN UTAMA -->
<div class="container py-5">

    <!-- HERO -->
    <section class="hero mb-5">

        <div class="row align-items-center">

            <div class="col-lg-12">

                <span class="badge bg-light text-primary mb-3">
                    LAYANAN ADMINISTRASI AKADEMIK
                </span>

                <h1 class="fw-bold mb-3">
                    Sistem Antrian Pelayanan BAA UMKT
                </h1>

                <p class="mb-3">
                    Selamat datang di sistem antrian pelayanan
                    Biro Administrasi Akademik Universitas
                    Muhammadiyah Kalimantan Timur.
                </p>

                <p>
                    Silakan isi data berikut untuk mendapatkan
                    nomor antrean pelayanan.
                </p>

                <!-- FORM PENGAMBILAN ANTREAN -->
                <div class="form-box">

                    <h4 class="section-title mb-4">
                        Formulir Pengambilan Antrean
                    </h4>

                    <form action="{{ route('antrian.ambil') }}"
                          method="POST">

                        @csrf

                        <!-- JENIS PENGGUNA -->
                        <div class="mb-3">

                            <label for="jenis_pengguna"
                                   class="form-label fw-bold">
                                Jenis Pengguna
                            </label>

                            <select name="jenis_pengguna"
                                    id="jenis_pengguna"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Jenis Pengguna --
                                </option>

                                <option value="Mahasiswa"
                                    {{ old('jenis_pengguna') == 'Mahasiswa' ? 'selected' : '' }}>
                                    Mahasiswa
                                </option>

                                <option value="Dosen"
                                    {{ old('jenis_pengguna') == 'Dosen' ? 'selected' : '' }}>
                                    Dosen
                                </option>

                                <option value="Umum"
                                    {{ old('jenis_pengguna') == 'Umum' ? 'selected' : '' }}>
                                    Umum
                                </option>

                            </select>
                        </div>

                        <!-- NAMA -->
                        <div class="mb-3">

                            <label for="nama"
                                   class="form-label fw-bold">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="nama"
                                   id="nama"
                                   class="form-control"
                                   placeholder="Masukkan nama lengkap"
                                   value="{{ old('nama') }}"
                                   required>
                        </div>

                        <!-- NIM -->
                        <div class="mb-3"
                             id="field_nim"
                             style="display: none;">

                            <label for="nim"
                                   class="form-label fw-bold">
                                NIM
                            </label>

                            <input type="text"
                                   name="nim"
                                   id="nim"
                                   class="form-control"
                                   placeholder="Masukkan NIM"
                                   value="{{ old('nim') }}">
                        </div>

                        <!-- KEPERLUAN -->
                        <div class="mb-4">

                            <label for="keperluan"
                                   class="form-label fw-bold">
                                Keperluan Pelayanan
                            </label>

                            <textarea name="keperluan"
                                      id="keperluan"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tuliskan keperluan pelayanan Anda"
                                      required>{{ old('keperluan') }}</textarea>
                        </div>

                        <!-- TOMBOL -->
                        <button type="submit"
                                class="btn btn-primary w-100 py-3 fw-bold">

                            Ambil Nomor Antrean

                        </button>

                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- INFORMASI ANTRIAN -->
    <div class="mb-4">

        <h4 class="section-title">
            Informasi Antrian
        </h4>

        <p class="text-secondary">
            Pantau informasi pelayanan BAA secara langsung.
        </p>

    </div>

    <div class="row g-4">

        <!-- NOMOR DIPANGGIL -->
        <div class="col-md-6">

            <div class="card info-card p-4 text-center">

                <h6 class="text-secondary">
                    NOMOR SEDANG DILAYANI
                </h6>

                <div class="queue-number" id="nomorSedangDilayani">
                    Belum ada nomor yang dipanggil.
                </div>

                <p class="text-secondary mb-0">
                    Informasi nomor pelayanan aktif.
                </p>

            </div>
        </div>

        <!-- ANTRIAN MENUNGGU -->
        <div class="col-md-6">

            <div class="card info-card p-4 text-center">

                <h6 class="text-secondary">
                    JUMLAH ANTRIAN MENUNGGU
                </h6>

                <div class="queue-number" id="jumlahMenunggu">
                    0
                </div>

                <p class="text-secondary mb-0">
                    Antrean menunggu pelayanan.
                </p>

            </div>
        </div>

    </div>

    <!-- INFORMASI SISTEM -->
    <div class="card info-card p-4 mt-4">

        <h5 class="section-title">
            Tentang Sistem Antrian
        </h5>

        <p class="text-secondary mb-0">
            Sistem ini menggunakan metode First In First Out (FIFO).
            Artinya, pengguna yang mengambil nomor antrean terlebih
            dahulu akan mendapatkan giliran pelayanan terlebih dahulu.
            Sistem terintegrasi dengan perangkat Internet of Things
            (IoT) untuk membantu menampilkan informasi nomor antrean.
        </p>

    </div>

</div>

<!-- FOOTER -->
<footer class="text-center py-4 mt-5">

    <div class="container">

        <p class="mb-1 fw-bold">
            BAA Universitas Muhammadiyah Kalimantan Timur
        </p>

        <small>
            © 2026 Sistem Antrian Pelayanan BAA UMKT
        </small>

    </div>

</footer>


<!-- SCRIPT PENYIMPANAN NOMOR ANTREAN -->
<script>
    @if (session('nomor_antrian'))
        localStorage.setItem(
            'nomor_antrian_baa',
            @json(session('nomor_antrian'))
        );
    @endif
</script>

<!-- SCRIPT NIM -->
<script>
    const jenisPengguna = document.getElementById('jenis_pengguna');
    const fieldNim = document.getElementById('field_nim');
    const inputNim = document.getElementById('nim');

    function aturNim() {
        if (jenisPengguna.value === 'Mahasiswa') {
            fieldNim.style.display = 'block';
            inputNim.required = true;
        } else {
            fieldNim.style.display = 'none';
            inputNim.required = false;
        }
    }

    jenisPengguna.addEventListener('change', aturNim);
    aturNim();
</script>

<!-- SCRIPT PEMANTAUAN STATUS ANTREAN PENGGUNA -->
<script>
    const kartuStatusAntrian = document.getElementById('kartuStatusAntrian');
    const nomorAnda = document.getElementById('nomorAnda');
    const badgeStatus = document.getElementById('badgeStatus');
    const notifikasiDipanggil = document.getElementById('notifikasiDipanggil');
    const notifikasiSelesai = document.getElementById('notifikasiSelesai');
    const pesanStatus = document.getElementById('pesanStatus');
    const namaAnda = document.getElementById('namaAnda');
    const keperluanAnda = document.getElementById('keperluanAnda');

    let nomorAntrian = localStorage.getItem('nomor_antrian_baa');

    let statusSebelumnya = nomorAntrian
        ? localStorage.getItem('status_antrian_baa_' + nomorAntrian) || ''
        : '';

    if (nomorAntrian) {
        kartuStatusAntrian.classList.remove('d-none');
        nomorAnda.textContent = nomorAntrian;
    }

    async function cekStatusAntrian() {
        if (!nomorAntrian) return;

        try {
            const response = await fetch(
                "{{ route('antrian.status') }}?nomor=" +
                encodeURIComponent(nomorAntrian),
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) return;

            const data = await response.json();

            if (!data.status) return;

            namaAnda.textContent = data.nama || '-';
            keperluanAnda.textContent = data.keperluan || '-';

            badgeStatus.textContent = data.status;
            badgeStatus.className = 'badge fs-6';

            notifikasiDipanggil.classList.add('d-none');
            notifikasiSelesai.classList.add('d-none');

            if (data.status === 'Menunggu') {
                badgeStatus.classList.add('bg-warning', 'text-dark');

                pesanStatus.textContent =
                    'Silakan menunggu hingga nomor Anda dipanggil.';

            } else if (data.status === 'Dipanggil') {
                badgeStatus.classList.add('bg-primary');

                notifikasiDipanggil.classList.remove('d-none');

                pesanStatus.textContent =
                    'Nomor Anda sedang dipanggil. Silakan menuju loket BAA UMKT.';

                if (statusSebelumnya !== 'Dipanggil') {
                    alert(
                        'Nomor antrean Anda sedang dipanggil! ' +
                        'Silakan menuju loket BAA UMKT.'
                    );
                }

            } else if (data.status === 'Selesai') {
                badgeStatus.classList.add('bg-success');

                notifikasiSelesai.classList.remove('d-none');

                pesanStatus.textContent =
                    'Pelayanan Anda telah selesai.';
            }

            statusSebelumnya = data.status;

            localStorage.setItem(
                'status_antrian_baa_' + nomorAntrian,
                statusSebelumnya
            );

        } catch (error) {
            console.log('Gagal memeriksa status antrean:', error);
        }
    }

    if (nomorAntrian) {
        cekStatusAntrian();
        setInterval(cekStatusAntrian, 3000);
    }
</script>

<!-- SCRIPT INFORMASI ANTRIAN -->
<script>
    async function perbaruiInformasiAntrian() {
        try {
            const response = await fetch(
                "{{ url('/api/informasi-antrian') }}",
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    cache: 'no-store'
                }
            );

            if (!response.ok) return;

            const data = await response.json();

            document.getElementById('nomorSedangDilayani').textContent =
                data.nomor_sedang_dilayani || 'Belum ada';

            document.getElementById('jumlahMenunggu').textContent =
                data.jumlah_menunggu ?? 0;

        } catch (error) {
            console.log('Gagal memperbarui informasi antrean:', error);
        }
    }

    perbaruiInformasiAntrian();
    setInterval(perbaruiInformasiAntrian, 3000);
</script>
</body>
</html>
