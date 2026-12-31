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