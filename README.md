# TracePack

Aplikasi web *traceability* produksi untuk lini **Blistering & Packing PT. Nipro Indonesia Jaya (Dept. 4)**. Setiap box dapat ditelusuri ke batch, produk, tanggal, dan operator yang mengerjakannya.

> **Alur kerja:** Operator 1 mencatat batch → Operator 2 mengemas dan mencetak label → Supervisor memantau dan menelusuri.

---

## Fitur

| Role | Fitur |
| :--- | :--- |
| **Operator 1 (Blister)** | Input batch (qty OK dan NG), validasi jenis NG, 10 riwayat terbaru |
| **Operator 2 (Packing)** | Input satu atau banyak box, *Pack Semua Sisa*, maksimal 50 pcs per box, cetak label satuan atau massal |
| **Supervisor** | Ringkasan dan grafik produksi, pencarian dan filter, trace per batch, export CSV (rekap atau per batch), kelola produk dan pengguna |

**Keamanan:** pembatasan akses per role, login maksimal 5 percobaan per menit, proteksi CSRF, dan penguncian data saat packing agar stok tidak terpakai dua kali.

---

## Teknologi

* **Backend:** PHP 8.3+, Laravel 13, MySQL
* **Frontend:** Blade, Bootstrap 5, Bootstrap Icons, Chart.js, JavaScript
* **Pengujian:** PHPUnit

> **Catatan:** Bootstrap, Bootstrap Icons, dan Chart.js dimuat dari CDN, sehingga memerlukan koneksi internet.

---

## Instalasi

Siapkan **PHP 8.3+** (ekstensi `pdo_mysql` aktif), **Composer**, dan **MySQL**.

```bash
git clone [https://github.com/iinpermatasari/tracepack-system.git](https://github.com/iinpermatasari/tracepack-system.git)
cd tracepack-system
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Buat database `tracepack`, lalu sesuaikan file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tracepack
DB_USERNAME=root
DB_PASSWORD=
```

Isi database dengan data demo, lalu jalankan aplikasi:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

> Untuk mengulang dari awal, gunakan `php artisan migrate:fresh --seed` *(semua data akan terhapus)*.

---

## Akun Demo

Password semua akun: **`password123`**

| Role | Username |
| :--- | :--- |
| **Operator 1** | `operator1`, `rizki.blister` |
| **Operator 2** | `operator2`, `dedi.packing` |
| **Supervisor** | `supervisor` |

> *Hanya untuk demo. Ganti password sebelum dipakai di lingkungan produksi.*

---

## Pengujian

```bash
php artisan test --compact
```