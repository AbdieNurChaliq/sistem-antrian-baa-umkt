# Sistem Antrean Pelayanan BAA UMKT

**Sistem Antrean Pelayanan Berbasis Web Terintegrasi Internet of Things Menggunakan Prinsip First In First Out (FIFO) pada Bagian Administrasi Akademik Universitas Muhammadiyah Kalimantan Timur.**

## 1. Deskripsi Proyek

Sistem Antrean Pelayanan BAA UMKT merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan antrean pelayanan pada Bagian Administrasi Akademik (BAA) Universitas Muhammadiyah Kalimantan Timur.

Sistem ini mengintegrasikan aplikasi web dengan perangkat Internet of Things (IoT) menggunakan ESP32. Pengguna dapat mengambil nomor antrean melalui halaman web, sedangkan petugas dapat mengelola dan memanggil antrean melalui dashboard.

Informasi pemanggilan antrean dikirimkan melalui HTTP API berbasis JSON ke perangkat ESP32. Perangkat tersebut digunakan untuk menampilkan nomor antrean pada layar OLED dan memberikan pemberitahuan melalui buzzer.

Aplikasi dan perangkat IoT dirancang untuk berkomunikasi melalui jaringan lokal tanpa memerlukan layanan cloud.

## 2. Tujuan Pengembangan

- Mempermudah proses pengambilan nomor antrean.
- Membantu petugas dalam mengelola dan memanggil antrean.
- Menerapkan metode First In First Out (FIFO) dalam pemrosesan antrean.
- Menyediakan informasi status antrean kepada pengguna.
- Mengintegrasikan aplikasi web dengan perangkat IoT.
- Menyimpan riwayat pelayanan untuk keperluan dokumentasi.

## 3. Fitur Sistem

### A. Halaman Pengguna
- Pengambilan nomor antrean melalui halaman web.
- Pengisian identitas dan keperluan pelayanan.
- Pemilihan jenis pengguna: Mahasiswa, Dosen, atau Umum.
- Informasi nomor dan status antrean.
- Pemantauan status antrean secara berkala.

### B. Dashboard Petugas
- Login petugas.
- Menampilkan daftar antrean.
- Memanggil antrean berikutnya.
- Menyelesaikan antrean yang sedang dilayani.
- Menampilkan informasi pengguna dan keperluan pelayanan.
- Menampilkan jumlah antrean berdasarkan status.

### C. Pengelolaan Antrean
- Penerapan metode First In First Out (FIFO).
- Pengelolaan status Menunggu, Dipanggil, dan Selesai.
- Pencegahan pemanggilan antrean berikutnya ketika masih terdapat antrean berstatus Dipanggil.
- Penyimpanan riwayat pemanggilan antrean.

### D. Integrasi Internet of Things
- Komunikasi antara aplikasi web dan ESP32 melalui HTTP API.
- Pengambilan informasi antrean oleh ESP32 secara berkala.
- Tampilan nomor antrean pada OLED SSD1306.
- Pemberitahuan pemanggilan menggunakan buzzer.
- Push button untuk pemanggilan manual.
- Penanganan kondisi ketika koneksi perangkat terputus.

### E. Riwayat Antrean
- Menampilkan riwayat pelayanan.
- Filter riwayat berdasarkan bulan dan tahun.
- Menampilkan informasi waktu pengambilan, pemanggilan, dan penyelesaian antrean.
- Export data riwayat antrean ke format Excel.

## 4. Metode Antrean

Sistem menggunakan metode First In First Out (FIFO), yaitu antrean yang masuk lebih dahulu akan diproses lebih dahulu.

Pemilihan antrean berikutnya dilakukan berdasarkan:
1. Waktu pengambilan antrean paling awal.
2. ID antrean paling kecil apabila terdapat waktu pengambilan yang sama.

Status antrean yang digunakan:
- **Menunggu:** antrean telah diambil dan menunggu pelayanan.
- **Dipanggil:** antrean sedang dipanggil atau dilayani.
- **Selesai:** proses pelayanan telah diselesaikan.

## 5. Arsitektur Sistem

Sistem terdiri dari beberapa komponen utama:

1. **Halaman Pengguna:** digunakan untuk mengambil nomor antrean dan memantau status.
2. **Dashboard Petugas:** digunakan untuk mengelola dan memanggil antrean.
3. **Server Aplikasi:** menjalankan aplikasi Laravel dan menyediakan HTTP API.
4. **Database:** MariaDB digunakan untuk menyimpan data antrean dan riwayat pemanggilan.
5. **Perangkat ESP32:** mengambil informasi antrean dari API dan mengendalikan perangkat keluaran.
6. **OLED dan Buzzer:** digunakan untuk menampilkan nomor antrean dan memberikan pemberitahuan.

ESP32 tidak mengakses database secara langsung. Komunikasi dengan sistem dilakukan melalui HTTP API berbasis JSON.

## 6. Teknologi yang Digunakan

### Perangkat Lunak
- PHP 8.5
- Laravel 12
- MariaDB
- HTML
- CSS
- JavaScript
- HTTP API (JSON)
- Laravel Excel
- Composer
- Node.js dan NPM
- Arduino IDE

### Perangkat Keras
- ESP32 DevKit V1
- OLED SSD1306 0.96 inci (128 × 64)
- Buzzer
- Push Button

## 7. Struktur Direktori

```text
sistem-antrian-baa-umkt/
│
├── app/
│   ├── Exports/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
│   └── images/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   ├── api.php
│   └── web.php
│
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

## 8. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP 8.2 atau lebih baru yang kompatibel dengan Laravel 12.
- Composer.
- Node.js dan NPM.
- MariaDB atau MySQL.
- Web server lokal, seperti XAMPP.
- Browser untuk mengakses aplikasi.

## 9. Instalasi dan Konfigurasi

### Langkah 1. Clone Repository

```bash
git clone https://github.com/AbdieNurChaliq/sistem-antrian-baa-umkt.git
```

### Langkah 2. Masuk ke Direktori Proyek

```bash
cd sistem-antrian-baa-umkt
```

### Langkah 3. Install Dependensi PHP

```bash
composer install
```

### Langkah 4. Install Dependensi Frontend

```bash
npm install
```

### Langkah 5. Membuat File Konfigurasi

Untuk Windows:

```powershell
copy .env.example .env
```

### Langkah 6. Membuat Application Key

```bash
php artisan key:generate
```

### Langkah 7. Membuat Database

Buat database dengan nama:

```text
db_antrian_baa
```

Database dapat dibuat melalui phpMyAdmin atau MariaDB.

### Langkah 8. Mengatur Konfigurasi Database

Sesuaikan konfigurasi berikut pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_antrian_baa
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MariaDB yang digunakan.

### Langkah 9. Menjalankan Migrasi Database

```bash
php artisan migrate
```

Perintah tersebut akan membuat tabel berdasarkan file migration yang tersedia pada proyek.

### Langkah 10. Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan frontend development server pada terminal terpisah:

```bash
npm run dev
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

## 10. Integrasi Perangkat ESP32

Perangkat ESP32 berkomunikasi dengan aplikasi web melalui HTTP API pada jaringan lokal.

ESP32 mengambil informasi antrean secara berkala dari server aplikasi. Informasi tersebut kemudian digunakan untuk memperbarui tampilan OLED dan mengendalikan buzzer ketika terdapat pemanggilan antrean.

Konfigurasi perangkat perlu disesuaikan dengan:
- Nama jaringan Wi-Fi.
- Password jaringan Wi-Fi.
- Alamat IP server aplikasi.
- Port server.
- Endpoint API yang digunakan.

Pastikan laptop dan ESP32 terhubung pada jaringan lokal yang sama.

## 11. Pengembang

**Abdie Nur Chaliq**

Program Studi Teknik Informatika  
Universitas Muhammadiyah Kalimantan Timur

## 12. Versi Proyek

- Repository: `sistem-antrian-baa-umkt`
- Versi: `v1.0`
- Keterangan: Versi Ujian Akhir

Repository GitHub:

https://github.com/AbdieNurChaliq/sistem-antrian-baa-umkt

## 13. Catatan

Proyek ini dikembangkan sebagai bagian dari penelitian tugas akhir Program Studi Teknik Informatika Universitas Muhammadiyah Kalimantan Timur.

File konfigurasi `.env` tidak disertakan dalam repository karena dapat memuat informasi sensitif. Pengguna perlu membuat file `.env` sendiri berdasarkan `.env.example` dan menyesuaikan konfigurasi lingkungan masing-masing.
