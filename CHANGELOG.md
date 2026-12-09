# Changelog ASSETA

## 2026-12-09 — Detailing aset, BON/SPJ BBM, notifikasi kas, dan Facility Care

### 1. Aset

- Tiga field akuntansi manual: **Nomor Akun**, **Tanggal Transaksi**, dan **Bukti** — tampil di form, detail, daftar aset, laporan inventaris HTML/PDF/Word, dan Cetak Profil.
- Seeder atribut kategori mengisi field detailing bawaan:
  - **Tanah:** luas, status/nomor/tanggal sertifikat, batas utara/selatan/timur/barat.
  - **Instalasi Pompa:** kapasitas, head, daya, merek/model, nomor seri.
  - **IPA/IPAM:** kapasitas produksi, volume reservoir, jumlah bak.
  - **Transmisi & Distribusi:** diameter, panjang, material, tahun pemasangan.
  - **Bangunan & Gedung:** luas bangunan, jumlah lantai, tahun bangun/renovasi, nomor PBG/IMB.
  - **Peralatan:** merek/model, nomor seri, daya/tegangan, jadwal kalibrasi.
  - **Kendaraan:** nomor rangka, nomor mesin, tahun, BPKB/STNK, pajak berikutnya, odometer.
  - **Inventaris Kantor:** bahan, ukuran, warna.
- **Luas Tanah** terisi otomatis dari polygon bila kosong; nilai manual selalu menang dan tampil di detail serta PDF profil.
- Dokumen pendukung dapat diunggah dari **form tambah/edit aset** (maks. 10 file, PDF/JPG/PNG/WebP, 10 MB) selain dari halaman detail.
- Form aset memakai tab **Informasi Dasar / Peta & Area / Nilai & Pajak / Foto & Dokumen**; **Status & Kondisi** berada di kolom kanan Informasi Dasar.
- Peta memiliki toggle **Aktif/Nonaktif** dan pilihan ringkas **Titik / Polygon**; tampilan kedua mode diseragamkan.
- Field kategori memakai gaya form biasa seperti **Bukti** dan dirender sebagai input teks (keyboard angka pada perangkat seluler).

### 2. Kas Kecil dan BBM

- Verifikasi SPJ kas kecil disatukan ke halaman **Pengeluaran Kas** (tab BON/kartu BON Belum SPJ); menu Verifikasi SPJ terpisah dihapus dan URL lama dialihkan.
- Transaksi BBM baru tersimpan sebagai **BON**; verifikasi SPJ mewajibkan foto nota/struk dan form permintaan yang disetujui, lalu status menjadi **Selesai**.
- Izin baru `verify_fuel::transaction` untuk role manajemen.
- Transaksi terverifikasi terkunci dari edit; penghapusan mengarsipkan status, verifier, dan path SPJ.
- PDF detail transaksi BBM menampilkan foto struk BBM dan form permintaan dari dokumen SPJ privat.
- Transaksi/deposit BBM dan pengisian/pengeluaran kas kecil **tidak lagi membuat agenda otomatis**; agenda lama tetap tersimpan.

### 3. Notifikasi

- Area notifikasi global di bawah navbar menampilkan pesan sesi, toast hasil aksi Livewire, dan maksimal tiga notifikasi database terbaru dengan tombol tandai dibaca.
- Verifikasi SPJ menampilkan pesan seperti **“SPJ 002/KRT-BBM/XII/2026 berhasil diverifikasi.”**
- Saldo kas kecil/BBM yang turun sampai ambang langsung mengirim notifikasi database ke pengguna berizin, tanpa menunggu command harian atau queue worker.
- Status dibedakan: **menipis** (masih ada saldo, warna kuning) dan **habis** (saldo Rp 0, warna merah). Banner tampil di halaman Saldo & Deposit BBM, Transaksi BBM, Pengisian Kas Kecil, dan Pengeluaran Kas Kecil.
- Perpindahan dari menipis ke habis mengirim notifikasi baru pada hari yang sama.

### 4. Perbaikan Agenda

- Perbandingan tanggal agenda kini memakai `whereDate`, sehingga konsisten untuk MySQL maupun SQLite yang menyimpan nilai tanggal sebagai datetime.
- Widget **Agenda Hari Ini** kembali menghitung agenda hari ini dengan benar: total, belum selesai, dan selesai.
- Widget **7 Hari ke Depan** tidak lagi menghitung agenda hari ini; cakupannya mulai besok sampai 7 hari ke depan.

### 5. Facility Care

- Kolom **Petugas** pada form laporan Facility Care berupa pilihan staff untuk **admin/super admin**.
- Untuk staff biasa, kolom disembunyikan dan otomatis diisi dengan nama pengguna yang login.

### 6. Manual Book

- Manual Book diperbarui ke versi 1.3: tab form aset, mode titik/polygon, luas tanah, dokumen form aset, BON/SPJ BBM, PDF SPJ, notifikasi menipis/habis, dan petugas Facility Care.

---

## Migrasi baru (2026-12-09)

| Migrasi | Isi |
| --- | --- |
| `2026_12_08_000010_add_accounting_fields_to_assets_table.php` | Nomor akun, tanggal transaksi, dan bukti akuntansi pada aset |
| `2026_12_09_000001_enable_tanah_boundary_and_luas_field.php` | Polygon default kategori Tanah dan field `luas_tanah` |
| `2026_12_09_000002_add_verification_to_fuel_transactions.php` | Status, verifier, catatan, dan path SPJ transaksi BBM |
| `2026_12_09_000003_add_fuel_verification_permission.php` | Izin `verify_fuel::transaction` |
| `2026_12_09_000004_seed_asset_category_detail_fields.php` | Field detailing bawaan untuk 8 kategori aset |

---

## 2026-12-08 — Rilis perbaikan agenda, kas, aset, dan peta

Dokumen ini merangkum perubahan yang baru saja digabung ke `main`.

### 1. Agenda & Dashboard

- Ringkasan “Agenda Hari Ini” kini menghitung agenda selesai maupun yang belum selesai (selain agenda batal), sehingga angkanya sama dengan isi kalender.
- Agenda dengan `end_date` kosong hanya dianggap aktif pada hari mulai, bukan selamanya.
- Agenda multi-hari yang sudah dimulai sebelumnya tetap muncul pada ringkasan 7 hari ke depan.
- Cache dashboard memakai tanggal WIB dan versi agenda, sehingga perubahan agenda langsung terlihat.
- Tanggal default modul yang membuat agenda otomatis memakai WIB agar tidak mundur satu hari pada dini hari.
- Penyelesaian agenda mewajibkan catatan dan foto pendukung; buka kembali agenda dibatasi untuk manajer dan menghapus bukti lama.

### 2. Facility Care

- Laporan dan pengaduan memiliki penugasan **Ditugaskan kepada**.
- Staff hanya melihat laporan/pengaduan yang ia buat atau yang ditugaskan kepadanya; manajer melihat semua.
- Tombol **Selesaikan** tersedia di kolom aksi bagi petugas yang ditugaskan, pembuat laporan, atau manajer.
- Izin `create/update/delete_facility_care` kini benar-benar diperiksa di level aksi, bukan hanya di tampilan.
- Izin baru: `view_all_facility_care` dan `complete_facility_care`.

### 3. Kode kategori aset

- Kode kategori ditampilkan sebelum nama, misalnya `3101 — Peralatan`, pada daftar aset, detail, form, peta, permintaan, dan cetak/PDF.

### 4. Kas kecil dan BBM

- Batas saldo kas kecil dapat diatur di **Panel Admin → Pengaturan Umum** (default Rp 100.000.000).
- Batas deposit BBM tetap per jenis BBM melalui `fuel_types.max_deposit` (contoh Rp 7.000.000).
- Deposit berikutnya dibatasi oleh `batas − saldo saat ini`; form menampilkan kapasitas maksimal dan pesan validasi.
- `max_deposit = 0` kini konsisten berarti **tidak dibatasi** di service, form, detail saldo, dan dashboard.
- Pengeluaran kas kecil baru tersimpan sebagai **BON** dan langsung mengurangi saldo kas.
- Halaman **Kas Kecil → Verifikasi SPJ** menampilkan BON; verifikasi wajib mengunggah foto nota/struk dan form permintaan yang sudah disetujui, lalu status menjadi **Selesai**.
- Setelah selesai, pengeluaran terkunci dari edit biasa dan bukti SPJ dapat dibuka oleh pengguna berizin.
- Dashboard kas kecil membedakan saldo kas fisik, total BON belum SPJ, dan total sudah SPJ.
- Izin baru: `verify_petty_cash::expense` (admin/super admin dan role manajemen).

### 5. Field dan dokumen aset

- Field tambahan per kategori dikelola di **Master → Atribut Kategori**:
  - key, label, tipe (`text`, `number`, `date`, `select`), satuan, bantuan, opsi.
  - wajib diisi, tampil di detail, dan tampil di PDF.
- Nilai field disimpan pada kolom JSON `assets.metadata`; key di luar skema kategori diabaikan.
- Dokumen pendukung aset (sertifikat, bukti kepemilikan, dsb.) dapat diunggah dari halaman detail.
  - Format PDF/JPG/PNG/WebP, maksimal 10 MB.
  - Disimpan privat di disk `local`; hanya pengguna dengan izin `view_asset` yang dapat membuka.
  - Bagian dokumen hanya muncul bila ada dokumen atau pengguna berhak mengunggah.

### 6. Polygon batas area

- Toggle **Batas Area (Polygon)** per kategori di halaman Atribut Kategori; umumnya diaktifkan untuk kategori Tanah.
- Editor polygon di form aset mendukung klik titik, batalkan titik, dan hapus semua.
- Batas: minimal 3 titik berbeda, maksimal 500 titik, koordinat tervalidasi, dan luas harus lebih dari nol.
- Satu aset menyimpan satu polygon pada kolom JSON `assets.boundary_geojson` (GeoJSON `Polygon`).
- Polygon dan pin lokasi dapat dipakai bersamaan.
- **Peta Aset** menampilkan polygon dan aset yang hanya punya area tanpa pin; detail aset menampilkan peta batas dan perkiraan luas.

### 7. Notifikasi saldo menipis

- Dashboard Kas Kecil dan BBM menampilkan peringatan ketika saldo berada di bawah ambang.
- Command baru `cash:check-low-balance` dijadwalkan setiap pukul **07:15** dan mencatat notifikasi database untuk pengguna dengan izin `view_any_petty_cash` / `view_any_fuel`.
- Notifikasi yang sama tidak dikirim berulang dalam 24 jam untuk kas/jenis BBM yang sama.
- Catatan: aplikasi belum memiliki pusat notifikasi (bell). Peringatan yang terlihat langsung oleh pengguna adalah banner dashboard; notifikasi command tersimpan di tabel `notifications`.

### 8. Manual Book

- Manual Book diperbarui ke versi 1.1: deposit dan batas saldo, alur BON/SPJ, field kategori, dokumen privat, polygon tanah, penugasan Facility Care, dan notifikasi saldo kas.

---

## Migrasi baru

| Migrasi | Isi |
| --- | --- |
| `2026_12_08_000002_add_assignment_and_completion_to_ob_work_reports.php` | Penugasan dan penyelesaian Facility Care |
| `2026_12_08_000003_add_facility_care_permissions.php` | Izin Facility Care |
| `2026_12_08_000004_add_balance_settings.php` | Setting batas/ambang saldo kas (settings migration) |
| `2026_12_08_000005_add_verification_to_petty_cash_expenses.php` | Status BON/Selesai dan bukti SPJ |
| `2026_12_08_000006_add_petty_cash_verification_permission.php` | Izin verifikasi SPJ |
| `2026_12_08_000007_add_asset_category_fields_and_metadata.php` | Tabel atribut kategori dan `assets.metadata` |
| `2026_12_08_000008_create_asset_documents_table.php` | Tabel `asset_documents` |
| `2026_12_08_000009_add_boundary_to_assets_and_categories.php` | `assets.boundary_geojson` dan `master_assets_category.boundary_enabled` |

## Halaman dan route baru

- `/app/petty-cash/spj` — dialihkan ke Pengeluaran Kas Kecil (tab BON).
- `/app/master/categories/fields` — Atribut Kategori Aset.
- Unduh dokumen aset melalui route `app.assets.documents.download` (wajib login dan berizin).

## Deployment

```bash
git pull
php artisan migrate --force
php artisan permission:cache-reset
php artisan optimize:clear
```

- Tidak ada perubahan dependency Composer.
- Build asset sudah ikut di repository; tidak perlu `npm run build` di server.
- Aktifkan cron scheduler agar notifikasi saldo berjalan otomatis:

```cron
* * * * * cd /path/ke/aplikasi && php artisan schedule:run >> /dev/null 2>&1
```

- Kategori Tanah sudah aktif polygon secara default; field detailing kategori sudah di-seed. Penyesuaian dapat dilakukan melalui **Master → Atribut Kategori**.
- Sesuaikan batas saldo kas dan ambang notifikasi melalui **Panel Admin → Pengaturan Umum** dan Master BBM.

## Pengujian

- `366` test lulus (`1619` assertions).
- PHPStan tanpa error.
- Blade view berhasil dikompilasi.
