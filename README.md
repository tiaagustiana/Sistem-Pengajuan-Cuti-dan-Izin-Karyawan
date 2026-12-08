# Sistem Informasi Pengajuan Cuti dan Izin Karyawan

Aplikasi web untuk mengelola pengajuan cuti dan izin karyawan beserta proses
persetujuannya oleh HRD. Dibuat dengan Laravel 10 sebagai proyek mata kuliah.

## Fitur

**Karyawan**
- Dashboard sisa kuota cuti per jenis, lengkap dengan pengajuan yang sedang menunggu
- Pengajuan cuti dengan validasi otomatis: kuota, hari kerja, bentrok tanggal, lampiran wajib
- Pengajuan izin (tanggal dan jam) dengan validasi jam kerja dan bentrok
- Riwayat pengajuan dengan filter status, detail, dan pembatalan selama masih menunggu
- Profil dan ganti password

**HRD**
- Dashboard ringkasan: pengajuan menunggu, siapa yang cuti dan izin hari ini
- Persetujuan cuti dan izin (kuota terpotong otomatis, persetujuan cuti bisa dibatalkan)
- Kelola karyawan (tambah, ubah, nonaktifkan, reset password), departemen, dan jenis cuti
- Kelola saldo cuti: generate saldo tahunan dan penyesuaian kuota dengan catatan dan riwayat
- Laporan cuti dan izin (detail, rekap per karyawan, rekap per departemen) dengan export Excel dan PDF

## Teknologi

- Laravel 10 (PHP 8.1+), MySQL
- Blade dengan template Matrix Admin (Bootstrap 4)
- maatwebsite/excel dan barryvdh/laravel-dompdf untuk export laporan

## Persyaratan

- PHP 8.1 atau lebih baru dengan ekstensi `gd`, `zip`, `mbstring`, `xml`, `pdo_mysql`
- Composer 2
- MySQL atau MariaDB
- Node.js **tidak** diperlukan (aset template sudah ada di `public/templates`)

## Instalasi

```bash
composer install
cp .env.example .env          # Windows (CMD): copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `izin`, sesuaikan `DB_USERNAME` dan
`DB_PASSWORD` di file `.env`, lalu jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun demo

Semua akun memakai password `password123`.

| Peran    | Email             | Keterangan       |
|----------|-------------------|------------------|
| HRD      | hrd@example.com   | Administrator HRD |
| Karyawan | budi@example.com  | IT Support       |
| Karyawan | siti@example.com  | Finance Staff    |
| Karyawan | andi@example.com  | Marketing Staff  |

Tanggal pada data contoh dibuat relatif terhadap hari saat `--seed` dijalankan.

## Aturan bisnis

- Hari cuti dihitung **hari kerja** (Senin–Jumat), tidak termasuk libur nasional.
- Kuota tersedia = kuota − hari terpakai − pengajuan yang masih menunggu.
- Jenis cuti dengan kuota default `0` dianggap **tanpa batas kuota** (mis. cuti sakit).
- Satu pengajuan tidak boleh melewati pergantian tahun dan tidak boleh bertabrakan
  dengan pengajuan lain yang masih aktif.
- Izin harus pada hari kerja dan di dalam jam kerja.
- Saat disetujui, kuota dicek ulang dan dipotong di dalam satu transaksi database
  dengan penguncian baris, sehingga dua HRD tidak bisa memproses pengajuan yang sama.
- Karyawan tidak pernah dihapus, hanya dinonaktifkan.
- Lampiran disimpan privat di `storage/app` dan hanya bisa dibuka oleh pemilik atau HRD.

## Konfigurasi

- `config/leave.php`: daftar hari libur dan jam kerja. Libur yang tanggalnya berubah
  tiap tahun (mis. Idul Fitri) perlu diisi manual di `holidays`.

## Struktur penting

| Lokasi | Isi |
|--------|-----|
| `app/Services` | Aturan bisnis: `LeaveService`, `PermissionService`, `ApprovalService`, `LeaveBalanceService`, `ReportService` |
| `app/Policies` | Hak akses per pengajuan (pemilik atau HRD) |
| `app/Http/Controllers/HRD`, `.../Karyawan` | Controller per peran |
| `routes/web.php` | Seluruh route, dikelompokkan per peran |
| `resources/views` | View Blade (`layouts`, `hrd`, `karyawan`, `auth`) |

## Pengujian

```bash
php artisan test
```

## Batasan

- Persetujuan hanya satu level (HRD), tanpa persetujuan atasan.
- Tidak ada notifikasi email atau in-app.
- Sisa cuti tidak dibawa otomatis ke tahun berikutnya; HRD dapat menyesuaikan kuota manual.
- Cuti Melahirkan juga dihitung dalam hari kerja.
