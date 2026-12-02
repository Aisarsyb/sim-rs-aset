# SIM-RS Aset

Aplikasi web berbasis Laravel dan Blade dengan konteks pengelolaan aset rumah sakit. Repositori ini memuat pemisahan route, controller, tampilan, dan database untuk pengembangan modul SIM-RS.

## Teknologi

- PHP dan Laravel untuk backend serta routing.
- Blade untuk tampilan antarmuka.
- Composer untuk dependensi PHP.

## Area aplikasi

Route pada `routes/web.php` memetakan area berikut:

| Area | Route | Controller |
| --- | --- | --- |
| Dashboard | `/dashboard` | `Modul6ReportController` |
| Aset | resource `/aset` | `Modul1AssetController` |
| Maintenance | `/maintenance` | `Modul2MaintenanceController` |
| Kalibrasi | `/calibration` | `Modul4CalibrationController` |
| Sumber daya dan keuangan | `/resource` | `Modul5ResourceFinanceController` |

Halaman `/` mengarahkan pengguna ke `/dashboard`. Daftar route menunjukkan struktur aplikasi; kelengkapan setiap alur perlu diperiksa dengan menjalankan proyek.

## Menjalankan secara lokal

### 1. Ambil kode

```bash
git clone https://github.com/Aisarsyb/sim-rs-aset.git
cd sim-rs-aset
composer install
composer check-platform-reqs
```

Gunakan versi PHP dan ekstensi yang memenuhi persyaratan dependensi proyek.

### 2. Siapkan lingkungan

- Siapkan berkas `.env` lokal. Jika proyek menyediakan `.env.example`, gunakan sebagai acuan.
- Sesuaikan konfigurasi database dengan database pengembangan yang berisi data dummy.
- Buat application key setelah berkas lingkungan tersedia:

```bash
php artisan key:generate
```

Periksa isi `database/` untuk migration dan seeder yang tersedia. Jalankan migration hanya setelah koneksi mengarah ke database pengembangan yang benar:

```bash
php artisan migrate
```

Jika proyek menggunakan proses build frontend, ikuti script dan dependensi yang tercantum pada manifest frontend proyek.

### 3. Jalankan server pengembangan

```bash
php artisan serve
```

Buka alamat yang ditampilkan terminal, kemudian akses `/dashboard`.

## Struktur kode

```text
app/          Logika aplikasi dan controller
routes/       Pemetaan endpoint
resources/    Tampilan dan sumber aset antarmuka
database/     Berkas database
public/       Aset yang disajikan web server
config/       Konfigurasi aplikasi
tests/        Direktori pengujian
```

## Pemeriksaan sebelum demo

1. Periksa daftar endpoint dengan `php artisan route:list`.
2. Coba alur tambah, lihat, ubah, dan hapus aset menggunakan data dummy.
3. Periksa validasi field wajib serta penanganan data tidak ditemukan.
4. Periksa akses dashboard dan setiap endpoint sesuai peran pengguna.
5. Cocokkan ringkasan laporan dengan data contoh.

Langkah ini merupakan rencana verifikasi, bukan laporan pengujian yang sudah lulus. Keberadaan direktori `tests/` tidak dengan sendirinya menunjukkan cakupan pengujian fitur.

## Status dan batasan

README ini menjelaskan struktur repositori dan titik awal untuk menjalankan aplikasi. Route yang terlihat belum menggunakan middleware autentikasi secara eksplisit di `routes/web.php`; pengaturan akses pada controller dan konfigurasi lain perlu ditinjau sebelum deployment publik.
