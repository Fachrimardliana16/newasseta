# Asseta — Asset Management App

Aplikasi manajemen aset berbasis **Laravel 10, Blade, Livewire 3, Alpine.js, dan Tailwind CSS**.

Repositori ini berisi UI aplikasi di `/app` dan panel administrasi di `/app/admin`. Tidak menggunakan Filament.

## Fitur

- Dashboard aset dan administrasi.
- Data aset, pencarian, filter, detail, foto privat, dan QR/barcode.
- Permintaan barang dengan approval lima tahap.
- Pembelian barang dari permintaan; aset hasil pembelian langsung masuk Data Aset.
- Mutasi, monitoring (termasuk scanner QR), pemeliharaan, penghapusan, dan pajak aset.
- Laporan OB dan pengelolaan ATK.
- Manajemen pengguna, role/permission, pegawai, struktur organisasi, pengaturan, activity log, dan exception log.
- Tema terang/gelap, tampilan mobile, dan konfigurasi PWA.

## Tech stack

- PHP 8.2+
- Laravel 10
- Livewire 3
- Tailwind CSS 3
- MySQL 5.7+
- Spatie Permission, Activitylog, Media Library, Settings
- milon/barcode dan DomPDF

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
npm install
npm run build
```

Sesuaikan koneksi database di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Root akan diarahkan ke `/app/login`.

Untuk pengembangan frontend:

```bash
npm run dev
```

## Akun awal

Seeder membuat akun `superadmin` dengan password awal `superadmin`. **Segera ganti password setelah login pertama** dan jangan gunakan kredensial default di production.

## Struktur utama

```text
/app                  UI aplikasi
/app/admin            Panel administrasi
/app/login            Login
/app/assets           Data aset
/app/requests         Permintaan barang
/app/purchases        Pembelian barang
/app/mutations        Mutasi aset
/app/monitorings      Monitoring aset
/app/maintenances     Pemeliharaan
/app/disposals        Penghapusan
/app/taxes            Pajak aset
```

## Test dan analisis

```bash
php artisan test
composer analyse
vendor/bin/pint --test
```

Test menggunakan database MySQL terpisah yang diatur di `phpunit.xml` (default `assets_test`), bukan database production.

## Lisensi

MIT — lihat [LICENSE](LICENSE).
