# Asseta — Asset Management App

Aplikasi manajemen aset berbasis **Laravel 10, Blade, Livewire 3, Alpine.js, dan Tailwind CSS**.

Repositori ini berisi UI aplikasi di `/app` dan panel administrasi di `/app/admin`. Tidak menggunakan Filament.

## Fitur

- Dashboard aset dan administrasi.
- Data aset, pencarian, filter, detail, foto privat, dan QR/barcode.
- Permintaan barang dengan approval lima tahap.
- Pembelian barang dari permintaan; aset hasil pembelian langsung masuk Data Aset.
- Mutasi, monitoring (termasuk scanner QR), pemeliharaan, penghapusan, dan pajak aset.
- Atribut tambahan per kategori aset (termasuk **Luas Tanah** dengan isian otomatis dari polygon), polygon batas area, dan dokumen pendukung privat yang dapat diunggah dari form tambah/edit maupun halaman detail aset.
- Agenda & kegiatan dengan tampilan kalender bulanan, penugasan ke banyak staff, pengulangan (harian, mingguan, 2 mingguan, bulanan, tahunan, kustom), pengingat pajak, peringatan, dan jadwal realisasi RKA. Catatan dari modul permintaan barang, pembelian, mutasi, monitoring, pemeliharaan, penghapusan, pajak aset, Facility Care, dan ATK otomatis masuk agenda. Transaksi/deposit BBM dan kas kecil tidak membuat agenda otomatis. Dashboard menampilkan agenda yang ditugaskan kepada staff, dan badge agenda hari ini tampil di menu.
- Kas BBM dengan saldo/deposit, transaksi berstatus **BON**, verifikasi SPJ (foto nota/struk + form permintaan yang disetujui), serta laporan PDF.
- Area notifikasi global di bawah navbar untuk pesan aksi dan notifikasi database yang belum dibaca.
- Laporan Facility Care untuk pekerjaan rutin dan pengaduan fasilitas.
- Pengambilan ATK dengan foto verifikasi barang dan pengambil, halaman Stock ATK, laporan pengambilan dalam modal dengan filter tanggal dan analisa, serta notifikasi stok menipis di dashboard (ambang dapat diatur di Pengaturan Umum).
- Cetak/unduh daftar inventaris per lokasi dan sub lokasi (Word `.docx`) dari halaman master Lokasi dan Sub Lokasi.
- Penempatan awal aset langsung dari form tambah aset tanpa mutasi manual.
- Manajemen pengguna, role/permission, pegawai, struktur organisasi, pengaturan, activity log, dan exception log.
- Tema terang/gelap, tampilan mobile, dan konfigurasi PWA.

## Tech stack

- PHP 8.2+
- Laravel 10
- Livewire 3
- Tailwind CSS 3
- MySQL 5.7+ / 8.x, atau SQLite 3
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

Untuk SQLite, buat file database lalu set:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/path/absolut/ke/database.sqlite
```

jalankan `php artisan migrate --seed`. MySQL tetap direkomendasikan untuk production.

Buka `http://127.0.0.1:8000`. Root akan diarahkan ke `/app/login`.

Aset hasil build Vite disertakan di `public/build` agar aplikasi bisa langsung dijalankan di server tanpa Node.js. Jika CSS/JS diubah, jalankan `npm run build` lagi.

Untuk pengembangan frontend:

```bash
npm run dev
```

## Akun awal

Login menggunakan **username** (bagian sebelum `@` pada email), bukan email. Email tetap wajib tersimpan di profil pengguna.

Seeder pengguna mengikuti data pengguna aktif saat ini. Semua akun memakai password awal `pdam891706` dan sudah terverifikasi. **Segera ganti password setelah login pertama** dan jangan gunakan kredensial default di production.

| Username | Nama | Role |
| --- | --- | --- |
| `aulia` | Aulia Alfi Ma'ruf | super_admin |
| `fachri` | Fachri | super_admin |
| `kholiq` | Muhamad Manshur Kholiq | super_admin |
| `kusumo` | Kusumo Satrio Utomo | admin |
| `yuniset` | Yuni Setyowati | admin |
| `rofid` | Rofid Alwan | staff_administrasi |
| `tuti` | Sugi Astuti | staff_administrasi |
| `tyan` | Tyan | staff_administrasi |
| `yadi` | Yadi | staff_ob |
| `soleh` | Soleh | staff_ob |
| `sinur` | Sinur | staff_ob |

Email memakai pola `<username>@pdampurbalingga.co.id`.

Seeder default hanya mengisi data referensi: role/permission, pengguna, pegawai, bagian, sub bagian, jabatan, cabang & unit, kategori, kondisi, status, status transaksi, lokasi, sub lokasi, jenis pajak, serta pengaturan umum dan mail. Data demo/transaksional tidak dijalankan oleh `db:seed`.

## Struktur utama

```text
/app                  UI aplikasi
/app/admin            Panel administrasi
/app/login            Login
/app/agenda           Agenda & kegiatan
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
