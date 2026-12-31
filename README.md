# TracePack

**TracePack** adalah aplikasi web *traceability* produksi dan packing untuk **PT. Nipro Indonesia Jaya (Dept. 4)**, lini **Blistering & Packing**. Aplikasi ini membantu pencatatan hasil produksi blister, proses packing box, pencetakan label, hingga pemantauan produksi dan laporan oleh Supervisor.

---

## Fitur Utama

### Operator 1 — Blister Insert
- Pencatatan hasil produksi blister per batch (produk, nomor batch, tanggal produksi, operator moulding, qty OK, dan qty NG).
- Validasi kondisional produk NG:
  - Jika qty NG lebih dari 0, jenis NG wajib dipilih.
  - Jika jenis NG dipilih, qty NG wajib diisi minimal 1.
- Riwayat 10 input batch terbaru, diurutkan berdasarkan tanggal produksi.
- Format tanggal `dd/mm/yyyy` dan angka ribuan dengan titik.

### Operator 2 — Packing & Label
- Input packing box untuk batch yang masih memiliki sisa pcs.
- Bulk packing (membuat beberapa box dalam satu proses).
- Tombol **Pack Semua Sisa** untuk mempacking seluruh sisa pcs ke dalam box penuh dan satu box parsial bila diperlukan.
- Validasi kapasitas box sesuai target produk (maksimal 50 pcs per box).
- Pagination riwayat box milik operator.
- Cetak label packing satu box maupun banyak box sekaligus, dilengkapi **ID Box** dan **Status Box** (OK/Rework).

### Supervisor — Monitoring & Master Data
- Dashboard KPI: jumlah batch, qty OK, qty NG, dan jumlah box.
- Grafik Chart.js:
  - Grafik batang (Bar) untuk hasil produksi OK per produk.
  - Grafik donat (Doughnut) untuk distribusi jenis NG.
- Filter pencarian, rentang tanggal produksi, dan status box.
- Penelusuran detail per batch (informasi produksi, rincian NG, dan data box packing).
- Export CSV:
  - Rekap semua batch (satu baris per batch).
  - Detail per batch (satu baris per box).
- CRUD Master Produk dan Master Pengguna (Supervisor, Operator 1, Operator 2).

### Autentikasi & Hak Akses
- Login menggunakan username dan password.
- Pembatasan percobaan login maksimal 5 kali per menit.
- Pengalihan halaman dashboard sesuai role pengguna.
- Middleware role untuk membatasi akses setiap halaman.

---

## Teknologi yang Digunakan

| Teknologi | Fungsi |
| --- | --- |
| PHP 8.3+ | Bahasa pemrograman backend |
| Laravel 13 | Framework utama aplikasi |
| MySQL | Database penyimpanan data |
| Blade | Template untuk halaman tampilan |
| Bootstrap 5 & Bootstrap Icons | Desain antarmuka dan ikon (CDN) |
| Chart.js | Grafik dashboard Supervisor (CDN) |
| JavaScript vanilla | Interaksi halaman (modal, toggle password, validasi NG, data packing) |
| PHPUnit | Pengujian otomatis |

---

## Panduan Instalasi Lokal

### 1. Clone Repository

```bash
git clone https://github.com/iinpermatasari/tracepack-system.git
cd tracepack-system
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Salin File Environment

```bash
copy .env.example .env
```

Atau di Linux/macOS:

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database MySQL

Buat database MySQL terlebih dahulu, misalnya `tracepack`, lalu sesuaikan bagian berikut di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tracepack
DB_USERNAME=root
DB_PASSWORD=
```

> Pastikan ekstensi `pdo_mysql` aktif di PHP.

### 6. Migrasi dan Seed Database

```bash
php artisan migrate --seed
```

Perintah tersebut menjalankan `ProductionDemoSeeder` yang berisi data demo akun pengguna, produk, batch produksi, NG, dan box packing.

Jika ingin mengulang database dari awal:

```bash
php artisan migrate:fresh --seed
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi di browser melalui alamat:

```text
http://127.0.0.1:8000
```

---

## Akun Demo

Akun berikut dibuat oleh `ProductionDemoSeeder` dan dapat digunakan untuk keperluan demo atau penilaian.

| Role | Nama | Username | Password |
| --- | --- | --- | --- |
| Operator 1 | Budi Santoso | `operator1` | `password123` |
| Operator 1 | Rizki Pratama | `rizki.blister` | `password123` |
| Operator 2 | Siti Aminah | `operator2` | `password123` |
| Operator 2 | Dedi Saputra | `dedi.packing` | `password123` |
| Supervisor | Andi Wijaya | `supervisor` | `password123` |

> Akun demo hanya untuk lingkungan pengembangan/demo. Ganti kata sandi sebelum digunakan di lingkungan produksi.

---

## Pengujian

Jalankan seluruh tes otomatis dengan:

```bash
php artisan test --compact
```

Tes mencakup alur login dan pembatasan percobaan login, hak akses role, input produksi Operator 1 (termasuk validasi NG kondisional), packing dan label Operator 2, dashboard/filter/grafik/export CSV Supervisor, CRUD master data, serta seeder demo.
