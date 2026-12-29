<?php

namespace App\Support;

/**
 * Structured FAQ content for the Super Admin Technical Documentation page.
 *
 * Answers are curated static HTML snippets rendered inside the FAQ section.
 */
final class TechnicalFaq
{
    /**
     * @return array<int, array{id: string, title: string, description: string, items: array<int, array{q: string, a: string}>}>
     */
    public static function groups(): array
    {
        return [
            [
                'id' => 'faq-umum',
                'title' => 'Umum, Akses & Navigasi',
                'description' => 'Konsep dasar aplikasi, cakupan modul, dan struktur area pengguna.',
                'items' => [
                    [
                        'q' => 'Apa itu ASSETA dan modul apa saja yang dicakupnya?',
                        'a' => 'ASSETA adalah aplikasi web manajemen aset dan operasional Perumdam Tirta Perwira Kabupaten Purbalingga. Modulnya mencakup siklus aset (permintaan, pembelian, mutasi, monitoring, pemeliharaan, penghapusan, pajak), agenda dan kegiatan, Facility Care dan pengaduan fasilitas, ATK dengan stok FIFO, kas BBM, kas kecil, direktori pegawai, master data, panel administrasi pengguna/role/pengaturan, log aktivitas, exception, layanan formulir internal bertoken, verifikasi laporan publik, serta ekspor PDF/Word/PNG dan cetak label.',
                    ],
                    [
                        'q' => 'Apa bedanya Panel Aplikasi, Panel Admin, dan layanan publik/internal?',
                        'a' => 'Panel Aplikasi berada di prefix <code>/app</code> dan berisi modul operasional sesuai permission pengguna. Panel Admin berada di <code>/app/admin</code>, hanya untuk Super Admin, berisi pengguna, role, pegawai, master organisasi, pengaturan, log aktivitas, dan exception. Layanan publik/internal berada di luar <code>/app</code>: halaman verifikasi laporan (<code>/verifikasi-laporan</code> dan <code>/v/{code}</code>), halaman publik agenda (<code>/agenda/{token}</code>), serta formulir internal bertoken (<code>/internal/pengaduan/{token}</code> dan <code>/internal/atk/{token}</code>).',
                    ],
                    [
                        'q' => 'Siapa yang boleh membuka Manual Book dan Technical Documentation?',
                        'a' => 'Manual Book tersedia untuk semua pengguna yang sudah login melalui menu profil pojok kanan atas. Technical Documentation hanya bisa dibuka Super Admin; komponen <code>TechnicalDocumentation::mount()</code> menolak pengguna lain dengan 403 dan link menunya juga tidak ditampilkan untuk non Super Admin.',
                    ],
                    [
                        'q' => 'Di mana menu Manual Book, Technical Documentation, dan Log Aktivitas pribadi berada?',
                        'a' => 'Ketiganya berada di dropdown menu profil pojok kanan atas, bukan di sidebar. Menu profil berisi <strong>Manual Book</strong>, <strong>Technical Documentation</strong> (khusus Super Admin), <strong>Aktivitas Saya</strong>, <strong>Ubah Profil</strong>, tautan kembali ke Panel Admin atau Panel Aplikasi, serta <strong>Keluar</strong>. Log aktivitas seluruh pengguna ada di Panel Admin > Log Aktivitas.',
                    ],
                    [
                        'q' => 'Bagaimana aplikasi menangani navigasi halaman?',
                        'a' => 'Sebagian besar halaman adalah komponen Livewire dengan layout <code>layouts.app</code>. Perpindahan halaman memakai <code>wire:navigate</code> sehingga Livewire mengambil HTML halaman baru dan mengganti isi <code>&lt;body&gt;</code> tanpa reload penuh. Karena body diganti, komponen JavaScript global (seperti modal password gate) harus melakukan rebind setelah navigasi; mekanisme ini sudah diperbaiki dengan cleanup <code>window.__assetaPasswordGateCleanup</code> pada <code>partials/password-gate.blade.php</code>.',
                    ],
                    [
                        'q' => 'Apakah ASSETA bisa diakses sebagai aplikasi di ponsel?',
                        'a' => 'Ya. ASSETA adalah PWA dengan <code>manifest.webmanifest</code>, ikon aplikasi, service worker <code>public/sw.js</code>, dan halaman <code>offline.html</code>. Tombol <strong>Pasang Aplikasi</strong> di menu profil memicu prompt install native di Android/Chrome atau menampilkan panduan Tambahkan ke Layar Utama di iOS. Navigasi halaman selalu diambil dari jaringan dan hanya fallback ke <code>offline.html</code> saat offline; data dinamis tidak di-cache untuk penggunaan offline.',
                    ],
                ],
            ],
            [
                'id' => 'faq-akun',
                'title' => 'Akun, Login, 2FA & Profil',
                'description' => 'Registrasi, sesi, faktor kedua, dan pengelolaan profil pengguna.',
                'items' => [
                    [
                        'q' => 'Bagaimana proses login dan apa saja pembatasnya?',
                        'a' => 'Login memakai <strong>username</strong> dan password melalui komponen <code>Auth\\Login</code>. Rate limiter membatasi 20 percobaan per IP dan 5 percobaan per kombinasi username+IP per 60 detik; blokir mencantumkan sisa waktu tunggu. Setelah berhasil, <code>last_login_at</code> diperbarui dan sesi diregenerasi. Pengguna dengan role <code>staff_ob</code> tanpa role lain diarahkan ke halaman Laporan Facility Care, pengguna lain ke URL intended atau dashboard.',
                    ],
                    [
                        'q' => 'Kenapa akun hasil registrasi belum bisa dipakai?',
                        'a' => 'Registrasi hanya aktif jika <code>REGISTRATION_ENABLED=true</code> (default false). Akun hasil registrasi tersimpan dengan status belum terverifikasi dan tidak dapat login sampai Super Admin memverifikasinya melalui Panel Admin > Pengguna. Saat login, sistem menolak akun dengan <code>email_verified_at</code> kosong dan menampilkan pesan untuk menghubungi Super Admin.',
                    ],
                    [
                        'q' => 'Bagaimana alur lupa password dan reset password?',
                        'a' => 'Halaman login menyediakan tautan <strong>Lupa password</strong>. Sistem mengirim email berisi tautan reset dengan token dan email pengguna; halaman reset meminta password baru beserta konfirmasinya. Email dikirim memakai konfigurasi SMTP dari Panel Admin > Pengaturan Mail, jadi SMTP harus benar sebelum fitur reset dipakai pengguna.',
                    ],
                    [
                        'q' => 'Apakah 2FA wajib dan bagaimana detail teknisnya?',
                        'a' => '2FA wajib untuk Super Admin: setelah login, Super Admin yang belum mengaktifkan 2FA diarahkan ke <code>app.two-factor.setup</code>. Pengguna lain dapat mengaktifkannya dari menu profil. Implementasi TOTP SHA1, 6 digit, periode 30 detik, dengan toleransi jendela plus-minus 2 langkah, dan mendukung kode pemulihan sekali pakai.',
                    ],
                    [
                        'q' => 'Apa isi sesi login 2FA dan kenapa bisa diminta verifikasi ulang?',
                        'a' => 'Saat login pengguna ber-2FA, sesi sementara menyimpan <code>2fa.pending_user_id</code>, <code>2fa.remember</code>, URL intended, dan <code>2fa.expires_at</code> (10 menit), lalu pengguna login penuh dibatalkan sampai kode diverifikasi di halaman tantangan. Setelah verifikasi, sesi menandai <code>2fa_passed</code>. Jika <code>2fa_passed</code> tidak ada pada request berikutnya, middleware <code>EnsureTwoFactorVerified</code> logout dan mengarahkan kembali ke login dengan pesan sesi berakhir. Pastikan server tidak membersihkan file sesi terlalu agresif.',
                    ],
                    [
                        'q' => 'Bagaimana kode pemulihan 2FA bekerja?',
                        'a' => 'Saat 2FA aktif, sistem membuat 8 kode pemulihan acak. Kode disimpan dalam keadaan terenkripsi (cast encrypted) dan setiap kode hanya bisa dipakai satu kali; saat dipakai, kode tersebut dihapus dari daftar. Pengguna dapat membuat ulang kode pemulihan dari halaman profil dengan memasukkan password saat ini. Kode lama otomatis tidak berlaku setelah regenerasi.',
                    ],
                    [
                        'q' => 'Apa saja yang bisa diubah di halaman Ubah Profil?',
                        'a' => 'Pengguna dapat mengubah firstname, lastname, username, email, dan foto avatar. Foto dibatasi gambar JPG/JPEG/PNG/WebP maksimal 2 MB, diproses menjadi WebP dengan sisi terpanjang 600 px kualitas 85, lalu disimpan pada media library koleksi <code>avatars</code>. Perubahan username dan email divalidasi unik di tabel users.',
                    ],
                    [
                        'q' => 'Bagaimana mengubah password sendiri dan apa efek sampingnya?',
                        'a' => 'Form ganti password meminta password saat ini, password baru minimal 8 karakter, dan konfirmasi yang sama. Setelah password diubah, sistem merotasi <code>remember_token</code>, menginvalidasi sesi, meregenerasi token CSRF, lalu login ulang pengguna di sesi saat ini. Tujuannya memutus sesi perangkat lain yang masih login dengan password lama.',
                    ],
                    [
                        'q' => 'Mengapa Super Admin wajib 2FA sementara role lain tidak?',
                        'a' => 'Aturan ini ditentukan oleh <code>User::requiresTwoFactorAuthentication()</code> yang bernilai true hanya untuk role super_admin. Role admin dan role operasional lain tetap bisa mengaktifkan 2FA secara opsional melalui profil. Middleware tidak memblokir role lain, tetapi pada login pengguna non Super Admin dengan 2FA aktif tetap melewati halaman tantangan 2FA.',
                    ],
                    [
                        'q' => 'Apa yang terjadi jika email verifikasi atau reset password tidak terkirim?',
                        'a' => 'Periksa Panel Admin > Pengaturan Mail lalu gunakan tombol kirim email uji. Error SMTP tidak ditampilkan detail ke pengguna untuk mencegah kebocoran kredensial; detailnya masuk ke <code>storage/logs/laravel.log</code>. Pastikan <code>QUEUE_CONNECTION=sync</code> agar notifikasi email langsung terkirim pada request yang sama jika tidak ada worker queue.',
                    ],
                ],
            ],
            [
                'id' => 'faq-role',
                'title' => 'Role, Permission, Menu & Panel Admin',
                'description' => 'Model hak akses granular, role bawaan, menu per role, dan batasan Panel Admin.',
                'items' => [
                    [
                        'q' => 'Role apa saja yang tersedia dari seeder?',
                        'a' => 'Seeder membuat role <code>super_admin</code>, <code>admin</code>, <code>kasubag</code>, <code>kabag</code>, <code>staff</code>, <code>direksi</code>, <code>kanit</code>, <code>kacab</code>, <code>kasie_teknis</code>, <code>kasie_umum</code>, <code>staff_administrasi</code>, dan <code>staff_ob</code>. Nama role Super Admin mengikuti konfigurasi <code>app.super_admin_role</code> dengan default <code>super_admin</code>.',
                    ],
                    [
                        'q' => 'Apa perbedaan hak Super Admin dan Admin?',
                        'a' => 'Super Admin memiliki semua permission, dapat membuka Panel Admin, mengelola pengguna/role/pegawai/master organisasi/pengaturan, melihat exception dan log aktivitas, serta satu-satunya role yang boleh menghapus data. Admin mendapat hampir semua permission non-hapus dan non-pengaturan sensitif dari <code>AdminRolePermissionsSeeder</code>, tetapi <code>EnsureAdminAccess</code> tetap membatasi area <code>/app/admin</code> hanya untuk Super Admin.',
                    ],
                    [
                        'q' => 'Bagaimana aturan hapus data diterapkan di server?',
                        'a' => 'Selain permission Spatie, <code>User::checkPermissionTo()</code> menolak semua permission yang diawali <code>delete</code>, <code>force_delete</code>, atau <code>forceDelete</code> untuk non Super Admin. Banyak komponen Livewire juga memeriksa <code>can(&#39;delete_...&#39;)</code> plus <code>isSuperAdmin()</code> pada aksi hapus massal. Jadi memberi permission delete ke role lain lewat editor role tetap tidak membuka akses hapus.',
                    ],
                    [
                        'q' => 'Kenapa permission dicek ulang di method Livewire?',
                        'a' => 'Request update Livewire dikirim ke endpoint <code>/livewire/update</code>, bukan ke route halaman asal, sehingga middleware route seperti <code>can:view_any_asset</code> tidak otomatis berjalan ulang. Karena itu setiap method aksi (save, delete, bulkDelete, verify, complete) memanggil <code>abort_unless(auth()->user()?->can(...), 403)</code> dan memeriksa ulang kepemilikan atau status data.',
                    ],
                    [
                        'q' => 'Bagaimana cara mengatur urutan dan visibilitas menu per role?',
                        'a' => 'Buka Panel Admin > Role & Permission lalu edit role. Form role memiliki bagian <strong>Menu Navigasi Role</strong> untuk scope <strong>Menu Aplikasi</strong> (<code>app</code>) dan <strong>Menu Panel Admin</strong> (<code>admin</code>). Super Admin dapat mencentang menu yang ditampilkan, memindahkan urutan dengan tombol naik/turun, dan memakai <strong>Reset ke default</strong>. Konfigurasi disimpan sebagai JSON di kolom <code>roles.menu_config</code> berisi <code>order</code> dan <code>hidden</code>.',
                    ],
                    [
                        'q' => 'Kenapa menu tidak muncul padahal role punya permission?',
                        'a' => 'Kemungkinan pertama menu disembunyikan pada <code>menu_config</code> role tersebut. Kemungkinan kedua permission item menu tidak dimiliki pengguna; menu hanya tampil jika <code>user->can()</code> lolos untuk permission item, lalu disaring lagi oleh preferensi menu role. Buka Panel Admin > Role & Permission, cek daftar permission yang tercentang dan bagian Menu Navigasi Role.',
                    ],
                    [
                        'q' => 'Kenapa role super_admin tidak bisa diedit atau dihapus?',
                        'a' => 'Form role dan daftar role memeriksa nama role terhadap <code>config(&#39;app.super_admin_role&#39;)</code> dan mengembalikan 403 untuk perubahan, penghapusan, maupun bulk delete role tersebut. Ini mencegah Super Admin terkunci dari sistem. Untuk mengubah akses Super Admin, ubah kode/seeder permission, bukan melalui UI role.',
                    ],
                    [
                        'q' => 'Apakah pengguna bisa menghapus akunnya sendiri atau Super Admin lain?',
                        'a' => 'Tidak. <code>UsersIndex::delete()</code> dan <code>UserForm::deleteUser()</code> menolak penghapusan akun sendiri dan menolak non Super Admin menghapus akun Super Admin. Penghapusan pengguna yang masih direferensikan data lain akan gagal dengan pesan bahwa pengguna masih terhubung dengan data lain; pindahkan atau selesaikan data tersebut lebih dulu.',
                    ],
                    [
                        'q' => 'Bagaimana akun pengguna bisa dibuat dari form pegawai?',
                        'a' => 'Panel Admin > Pegawai menyediakan opsi pembuatan akun pengguna dari data pegawai. Form tersebut memvalidasi username/email unik, role yang diizinkan, dan password minimal 8 karakter dengan konfirmasi. Aksi ini membutuhkan permission <code>create_user</code> dan dicatat di log aktivitas sebagai pembuatan pengguna dari form pegawai.',
                    ],
                ],
            ],
            [
                'id' => 'faq-keamanan',
                'title' => 'Keamanan & Konfirmasi Password',
                'description' => 'Password gate, header keamanan, upload aman, dan praktik keamanan aplikasi.',
                'items' => [
                    [
                        'q' => 'Kenapa menyimpan perubahan atau menghapus data meminta konfirmasi password?',
                        'a' => 'Ini lapisan keamanan kedua setelah permission. Hook <code>Livewire::listen(&#39;call&#39;, ...)</code> di <code>AppServiceProvider</code> memeriksa <code>PasswordConfirmation::isFresh()</code> sebelum method hapus atau method simpan edit berjalan. Jika belum ada konfirmasi dalam 120 detik terakhir, server membalas 403 dengan pesan <em>Konfirmasi password diperlukan untuk melanjutkan.</em>',
                    ],
                    [
                        'q' => 'Kenapa membuka halaman atau modal edit tidak meminta password?',
                        'a' => 'Memang dirancang begitu. Password diminta saat submit simpan atau hapus, bukan saat membuka form. Modal konfirmasi global <code>partials/password-gate.blade.php</code> mencegat event submit form edit atau klik aksi hapus, lalu mengirim password ke endpoint <code>/app/confirm-password</code>. Jika benar, timestamp konfirmasi disimpan di session dan aksi dilanjutkan otomatis.',
                    ],
                    [
                        'q' => 'Berapa lama konfirmasi password berlaku dan kapan harus mengulang?',
                        'a' => 'Konfirmasi disimpan di session dengan kunci <code>sensitive_actions_confirmed_at</code> dan TTL 120 detik. Setelah lewat 120 detik, aksi simpan/hapus berikutnya akan meminta password lagi. Jika Anda membuka dua tab dan salah satu tab sudah konfirmasi, tab lain memakai session yang sama selama belum kedaluwarsa.',
                    ],
                    [
                        'q' => 'Bagaimana alur teknis modal konfirmasi password dan kenapa pernah muncul 403?',
                        'a' => 'Script gate menangkap submit event di fase capture, memanggil <code>POST /app/confirm-password</code> dengan CSRF token, lalu menjalankan ulang <code>form.requestSubmit()</code> dengan flag bypass. Sebelum perbaikan rebind, <code>wire:navigate</code> mengganti <code>&lt;body&gt;</code> sehingga listener lama menunjuk modal yang sudah terlepas dari DOM; klik pertama tidak menampilkan modal, klik kedua lolos ke server dan menjadi 403. Sekarang script lama dibersihkan lewat <code>window.__assetaPasswordGateCleanup</code> dan diikat ulang ke modal baru.',
                    ],
                    [
                        'q' => 'Kenapa aksi hapus/edit tertentu memakai modal password bawaan komponen, bukan modal global?',
                        'a' => 'Beberapa layar seperti form pengguna, role, pengaturan umum, mail, tautan internal, dan employee form memiliki field <code>adminPassword</code> sendiri dengan validasi Laravel <code>current_password</code>. Form tersebut diberi atribut <code>data-password-gate-skip</code> agar tidak dicegat modal global. Ini memastikan validasi password tetap terjadi di server pada method aksi, bukan hanya di JavaScript.',
                    ],
                    [
                        'q' => 'Header keamanan apa saja yang dikirim aplikasi?',
                        'a' => 'Middleware <code>SecurityHeaders</code> mengirim X-Frame-Options SAMEORIGIN, X-Content-Type-Options nosniff, Strict-Transport-Security saat HTTPS, Content-Security-Policy yang membatasi script/style/img/font/connect, Cross-Origin-Opener-Policy same-origin, Cross-Origin-Resource-Policy same-origin, Referrer-Policy strict-origin-when-cross-origin (jika route tidak menetapkan lain), Permissions-Policy yang membatasi kamera/mikrofon/lokasi hanya self, dan Cache-Control no-store private untuk respons pengguna terautentikasi.',
                    ],
                    [
                        'q' => 'Bagaimana file foto dan dokumen privat dilindungi?',
                        'a' => 'Foto aset, dokumen aset, foto bukti ATK, foto laporan Facility Care, lampiran permintaan, dan dokumen SPJ disimpan di disk <code>local</code> (storage/app/private) atau media privat lalu disajikan lewat controller yang memeriksa permission dan kepemilikan, bukan URL publik langsung. Nama file acak 40 karakter, dan file SVG/HTML/PHP ditolak oleh <code>ImageUpload</code> untuk mencegah stored XSS.',
                    ],
                    [
                        'q' => 'Bagaimana kompresi gambar dan pembatasan upload bekerja?',
                        'a' => '<code>ImageUpload</code> mengonversi gambar raster ke WebP memakai GD lalu fallback ke Imagick; jika keduanya tidak tersedia, file asli disimpan dan dicatat warning di log. Ukuran sisi terpanjang dibatasi per konteks (misal 1920 px untuk foto aset, 600 px untuk avatar, 512 px untuk logo), kualitas default 82. Sumber gambar di atas 40 juta piksel ditolak untuk mencegah kehabisan memori.',
                    ],
                    [
                        'q' => 'Validasi khusus apa yang ditambahkan untuk input berbahaya?',
                        'a' => 'Rule <code>safe_numeric</code> membatasi string angka maksimal 40 karakter dan harus numerik; rule <code>safe_email</code> membatasi email maksimal 255 karakter, menolak karakter kontrol CR/LF, lalu memvalidasi format email. TrimStrings dan Middleware standar Laravel tetap berjalan. Nama dan nomor aset dinormalisasi ke huruf kapital lewat <code>TextNormalizer</code>.',
                    ],
                ],
            ],
            [
                'id' => 'faq-aset',
                'title' => 'Aset & Master Data',
                'description' => 'Struktur data aset, atribut kategori, master data, dan proses input aset.',
                'items' => [
                    [
                        'q' => 'Field apa saja yang wajib saat menambah atau mengedit aset?',
                        'a' => 'Wajib: <code>assets_number</code> (unik), <code>name</code>, <code>category_id</code>, <code>status_id</code>, <code>condition_id</code>, <code>purchase_date</code> (tidak boleh setelah hari ini), <code>price</code> (angka minimal 0), <code>funding_source</code>, <code>brand</code>, <code>book_value</code> (angka minimal 0), dan <code>book_value_expiry</code> (tidak sebelum tanggal pembelian). Opsional: nomor akun, tanggal transaksi akuntansi, bukti akuntansi, deskripsi maksimal 2000 karakter, foto, dokumen, koordinat/area, atribut kategori, penempatan awal, dan data pajak.',
                    ],
                    [
                        'q' => 'Apa saja kategori aset bawaan dan bagaimana menambah kategori baru?',
                        'a' => 'Kategori awal dari seeder: Tanah dan Penyempurnaan Tanah, Instalasi Sumber Air, Instalasi Pompa, Instalasi Pengolahan Air (IPA/IPAM), Instalasi Transmisi dan Distribusi, Bangunan dan Gedung, Peralatan dan Perlengkapan, Kendaraan / Alat Angkut, dan Inventaris / Perabot Kantor. Kategori dikelola di Master > Kategori oleh pengguna dengan permission master aset kategori; setiap kategori punya kode singkat yang dipakai pada format nomor aset hasil pembelian.',
                    ],
                    [
                        'q' => 'Bagaimana atribut dinamis per kategori bekerja?',
                        'a' => 'Master > Atribut Kategori menyimpan definisi field per kategori pada model <code>AssetCategoryField</code> dengan tipe <code>text</code>, <code>number</code>, <code>date</code>, atau <code>select</code>, opsi pilihan, satuan, teks bantuan, urutan, flag wajib, tampil di detail, dan tampil di PDF. Nilai yang diisi pengguna disimpan sebagai JSON di kolom <code>assets.metadata</code> dan dirender otomatis di form aset sesuai kategori yang dipilih.',
                    ],
                    [
                        'q' => 'Bagaimana format nomor aset yang dibuat otomatis?',
                        'a' => '<code>AssetNumberGenerator</code> memakai format <code>aaaa.bb.cc.dddd.ee.ff.gggg</code> dan menambahkan akhiran huruf untuk quantity lebih dari satu. <code>aaaa</code> kode kategori, <code>bb</code> selalu 00, <code>cc</code> kode lokasi dua digit, <code>dddd</code> nomor urut tahunan per faktur/permintaan, <code>ee</code> tanggal, <code>ff</code> bulan, <code>gggg</code> tahun. Nomor aset yang diinput manual di form aset tetap divalidasi unik dan tidak harus mengikuti format ini.',
                    ],
                    [
                        'q' => 'Bagaimana urutan langkah dari permintaan sampai aset tercatat?',
                        'a' => 'Permintaan Barang dibuat multi-item dan harus lolos 5 tahap persetujuan; setelah lengkap, Pembelian Barang memproses unit yang dibeli, membuat baris <code>AssetPurchase</code> dan data <code>Asset</code> beserta nomor aset, serta membuat pajak aset jika diisi. Setelah itu siklus berjalan lewat Mutasi/penempatan, Monitoring, Pemeliharaan, Penghapusan, dan pembayaran/pengingat Pajak. Detail transaksinya dijelaskan di grup FAQ siklus aset.',
                    ],
                    [
                        'q' => 'Apa fungsi kolom data akuntansi pada aset?',
                        'a' => 'Kolom <code>account_number</code>, <code>accounting_transaction_date</code>, dan <code>accounting_proof</code> bersifat opsional untuk mencatat nomor akun, tanggal transaksi pembukuan, dan bukti akuntansi aset. Nilainya tampil di daftar aset, detail aset, laporan inventaris, serta Cetak Profil. Nilai kosong disimpan sebagai null agar kompatibel dengan kolom DATE MySQL.',
                    ],
                    [
                        'q' => 'Master data apa saja yang ada dan bagaimana cache-nya diperbarui?',
                        'a' => 'Master aset terdiri dari kategori, kondisi, status, lokasi, sub lokasi, status transaksi, jenis pajak, dan field kategori. Master organisasi terdiri dari departemen, sub departemen, jabatan, dan cabang/unit. <code>MasterOptions</code> meng-cache opsi dropdown; cache dihapus otomatis lewat event model <code>saved</code> dan <code>deleted</code> untuk master yang terdaftar di <code>AppServiceProvider</code>. Jika data master terasa tidak berubah, cek apakah model tersebut terdaftar pada daftar invalidasi cache.',
                    ],
                    [
                        'q' => 'Kenapa sub lokasi harus sesuai dengan lokasi yang dipilih?',
                        'a' => 'Rule validasi <code>sub_location_id</code> memakai <code>Rule::exists</code> dengan kondisi <code>location_id</code> sama dengan lokasi yang dipilih di form. Jika pengguna mengganti lokasi, field sub lokasi di-reset agar tidak menyimpan kombinasi yang tidak valid. Pada form edit, nilai kosong dinormalisasi menjadi null sebelum validasi agar rule nullable berjalan benar.',
                    ],
                    [
                        'q' => 'Apakah status aset otomatis berubah saat penghapusan?',
                        'a' => 'Ya. <code>RecordAssetDisposalAction</code> mencatat baris penghapusan lalu mengubah <code>status_id</code> aset menjadi master status bernama <code>Inactive</code> jika ada. Aset tidak langsung di-soft delete saat disposal; data aset tetap ada dan dapat ditelusuri riwayat penghapusannya. Hapus aset dari daftar adalah aksi terpisah yang hanya boleh dilakukan Super Admin dengan konfirmasi password.',
                    ],
                    [
                        'q' => 'Property apa saja yang dilacak otomatis pada data aset?',
                        'a' => 'Observer <code>UserTrackingObserver</code> mengisi <code>created_by</code>, <code>updated_by</code>, <code>deleted_by</code>, dan membersihkan <code>deleted_by</code> saat restore untuk model yang memiliki kolom fillable tersebut. Observer <code>DeletionAuditObserver</code> mencatat setiap penghapusan model ke activity log bila model tidak memakai trait Spatie LogsActivity, sedangkan model yang memakai LogsActivity sudah mencatat event deleted sendiri.',
                    ],
                    [
                        'q' => 'Apakah aset bisa di-soft delete dan bagaimana memulihkannya?',
                        'a' => 'Model <code>Asset</code> memakai <code>SoftDeletes</code>, sehingga penghapusan dari daftar mengisi <code>deleted_at</code> dan <code>deleted_by</code>, bukan menghapus baris fisik. Data yang sudah dihapus tersembunyi dari query normal. Pemulihan tidak tersedia lewat tombol UI umum; lakukan lewat tinker/artisan dengan hati-hati dan catat di log aktivitas jika perlu.',
                    ],
                    [
                        'q' => 'Apakah ada laporan inventaris aset?',
                        'a' => 'Ada. Menu Aset > Laporan Inventaris menampilkan rekap inventaris dengan filter, dan tersedia ekspor Word <code>.docx</code> per lokasi/sub lokasi melalui <code>AssetInventoryWordDocument</code>. Tersedia juga ekspor PDF untuk daftar aset, permintaan, pembelian, mutasi, monitoring, pemeliharaan, penghapusan, dan pajak melalui <code>ExportPdfController</code>.',
                    ],
                ],
            ],
            [
                'id' => 'faq-siklus-aset',
                'title' => 'Permintaan, Pembelian & Siklus Aset',
                'description' => 'Workflow permintaan barang, persetujuan lima tahap, pembelian, mutasi, monitoring, pemeliharaan, dan penghapusan.',
                'items' => [
                    [
                        'q' => 'Bagaimana alur persetujuan Permintaan Barang?',
                        'a' => 'Permintaan memiliki 5 tahap boolean: <code>kepala_sub_bagian</code>, <code>kepala_bagian_umum</code>, <code>kepala_bagian_keuangan</code>, <code>direktur_umum</code>, dan <code>direktur_utama</code>. Halaman Persetujuan Permintaan dapat diakses pengguna dengan permission <code>approve_asset::requests</code> dan hanya selama <code>purchase_status</code> masih <code>pending</code> atau <code>in_progress</code>. Jika semua tahap true, <code>status_request</code> menjadi lengkap dan permintaan siap diproses di Pembelian Barang.',
                    ],
                    [
                        'q' => 'Kapan permintaan tidak bisa diedit atau dihapus?',
                        'a' => '<code>SaveAssetRequestAction</code> menolak edit jika <code>purchase_status</code> bukan <code>pending</code> atau permintaan sudah memiliki data pembelian. Jika daftar item berubah saat edit, semua tahap persetujuan direset ke false dan dicatat di activity log dengan event <code>approval_reset</code>. Penghapusan hanya boleh Super Admin dan ditolak jika sudah ada pembelian atau status bukan pending/cancelled.',
                    ],
                    [
                        'q' => 'Bagaimana pembelian barang memproses unit dan membuat aset?',
                        'a' => '<code>ProcessPurchaseAction</code> berjalan dalam transaksi database dengan <code>lockForUpdate</code> pada permintaan. Aksi memvalidasi status permintaan, kelengkapan persetujuan, item milik permintaan, tanggal pembelian tidak sebelum tanggal permintaan, jumlah unit tidak melebihi sisa yang belum dibeli, minimal 1 unit per item, dan nilai pajak lebih dari nol jika pajak diaktifkan. Setiap unit membuat <code>AssetPurchase</code> dan <code>Asset</code> dengan nomor aset yang dibagikan dari nomor urut tahunan yang sama.',
                    ],
                    [
                        'q' => 'Bagaimana arah mutasi aset ditentukan otomatis?',
                        'a' => '<code>RecordAssetMutationAction</code> menyimpan baris mutasi dan menyalin <code>transaction_status_id</code> ke aset. <code>isCurrentlyOut()</code> menghitung jumlah mutasi berstatus <code>Transaksi Keluar</code> dibanding <code>Transaksi Masuk</code>; jika keluar lebih banyak, status berikutnya adalah Transaksi Masuk, dan sebaliknya. Ini mencegah dua mutasi keluar berturut-turut tanpa transaksi masuk.',
                    ],
                    [
                        'q' => 'Apa yang terjadi saat penempatan aset diubah dari form edit aset?',
                        'a' => 'Jika lokasi, sub lokasi, atau penanggung jawab pada form edit berbeda dari mutasi terakhir, sistem membuat mutasi baru bertanggal hari ini dengan deskripsi perubahan penempatan dari form edit aset. Perubahan penempatan dan sinkronisasi pajak dijalankan dalam <code>AgendaAutoCreator::withoutAutoAgenda()</code> agar tidak memicu agenda otomatis. Jika tidak ada perubahan penempatan, tidak ada mutasi baru.',
                    ],
                    [
                        'q' => 'Bagaimana monitoring aset melalui scan QR/barcode bekerja?',
                        'a' => 'Halaman <code>MonitoringScanner</code> membutuhkan permission <code>create_asset::monitoring</code>. Pengguna memasukkan nomor aset atau scan QR; sistem mencari aset berdasarkan nomor aset atau ID, menampilkan peringatan kondisi, lalu menyimpan record <code>AssetMonitoring</code> berisi tanggal, kondisi baru, dan deskripsi. Setelah kondisi aset berubah, pengguna dapat langsung membuat catatan pemeliharaan bila perlu. Tombol tengah navigasi bawah ponsel mengarah ke scanner ini.',
                    ],
                    [
                        'q' => 'Apa saja data pemeliharaan aset?',
                        'a' => 'Form pemeliharaan mencatat tanggal pemeliharaan, aset, jenis servis, lokasi servis, biaya servis, deskripsi, dan file invoice. File invoice disimpan privat dan dapat diunduh lewat route <code>maintenance.invoice</code>. Model <code>AssetMaintenance</code> memakai UUID dan soft delete; penghapusan tercatat di log aktivitas.',
                    ],
                    [
                        'q' => 'Apa saja data penghapusan aset dan dokumen yang dihasilkan?',
                        'a' => 'Penghapusan mencatat nomor disposal, tanggal, aset, nilai buku, nilai disposal, alasan, proses, pegawai, petugas, kepala sub bagian, direktur, catatan, dan dokumen. Setelah disimpan, status aset menjadi Inactive. Tersedia halaman cetak SK penghapusan di route <code>disposal.cetak-sk</code> dan ekspor PDF daftar penghapusan.',
                    ],
                    [
                        'q' => 'Apakah siklus aset otomatis membuat agenda?',
                        'a' => 'Sejak aturan terbaru, pembuatan aset, penempatan awal, dan sinkronisasi pajak dari form aset dibungkus <code>withoutAutoAgenda()</code> agar tidak membuat agenda otomatis. Record operasional lain seperti permintaan, pembelian, mutasi, monitoring, pemeliharaan, penghapusan, pajak, BBM, kas kecil, dan laporan Facility Care dapat membuat agenda otomatis lewat <code>AgendaAutoCreator</code> dengan label corresponding dan satu agenda per record (dicek dengan <code>withTrashed()</code> pada related_type/related_id).',
                    ],
                ],
            ],
            [
                'id' => 'faq-peta-dokumen',
                'title' => 'Peta, Foto, Dokumen & Pajak Aset',
                'description' => 'Koordinat, polygon area, lampiran privat, dan pengelolaan pajak aset.',
                'items' => [
                    [
                        'q' => 'Bagaimana mode Titik dan Polygon pada peta aset bekerja?',
                        'a' => 'Form aset memiliki toggle Lokasi Peta dengan pilihan mode Titik atau Polygon. Mode Titik memakai <code>form.latitude</code>, <code>form.longitude</code>, dan alamat; koordinat harus berada di rentang -90 sampai 90 dan -180 sampai 180 serta saling melengkapi. Mode Polygon memakai array <code>boundaryPoints</code> minimal 3 titik, maksimal 500 titik (konstanta <code>GeoBoundary::MAX_POINTS</code>), dan disimpan sebagai GeoJSON di kolom <code>boundary_geojson</code>.',
                    ],
                    [
                        'q' => 'Kapan batas area polygon diizinkan untuk suatu kategori?',
                        'a' => 'Panel kategori/Atribut Kategori memiliki pengaturan batas polygon per kategori. Jika kategori tidak mengizinkan polygon, input area tidak ditampilkan atau ditolak saat validasi. Kategori Tanah aktif secara default karena paling umum membutuhkan batas bidang. Satu aset hanya menyimpan satu polygon.',
                    ],
                    [
                        'q' => 'Bagaimana luas tanah otomatis dihitung dari polygon?',
                        'a' => 'Jika kategori memiliki field kategori dengan key <code>luas_tanah</code>, mode polygon aktif, nilai <code>luas_tanah</code> belum diisi, dan titik polygon minimal 3, sistem menghitung luas memakai <code>GeoBoundary::areaSquareMeters()</code> dan menyimpannya dengan pembulatan 2 desimal. Jika pengguna mengisi luas manual, nilai manual yang dipakai. Perhitungan memakai proyeksi/geometri sederhana untuk estimasi, bukan pengukuran kadaster resmi.',
                    ],
                    [
                        'q' => 'Apa saja batasan upload foto aset?',
                        'a' => 'Foto aset menerima JPG, JPEG, PNG, atau WebP dengan ukuran maksimal 5 MB. Foto lama dihapus setelah transaksi database commit dan setelah file baru berhasil disimpan; jika penyimpanan database gagal, file baru dihapus lagi. Foto disimpan di disk <code>local</code> dan hanya dapat diakses lewat route berizin <code>app.assets.photo</code>.',
                    ],
                    [
                        'q' => 'Apa saja batasan dokumen pendukung aset?',
                        'a' => 'Dokumen menerima PDF, JPG, JPEG, PNG, dan WebP dengan ukuran maksimal 10 MB per file (<code>AssetDocumentService::MAX_KB = 10240</code>) dan maksimal 10 file per penyimpanan dari form aset. Judul dan tipe dokumen dapat diatur; file disimpan di <code>storage/app/private/asset-documents/{asset_id}</code> pada disk <code>local</code> dan diunduh lewat route berizin <code>app.assets.documents.download</code>. Upload dan hapus dokumen masing-masing dicatat ke activity log.',
                    ],
                    [
                        'q' => 'Bagaimana pajak aset dikaitkan dengan kategori?',
                        'a' => 'Master > Jenis Pajak menyimpan jenis pajak per kategori aset. Saat kategori dipilih di form aset, <code>syncTaxes()</code> memuat jenis pajak aktif kategori tersebut dan membuat baris form pajak berisi enabled, nominal, jatuh tempo, serta informasi periode. Pajak yang dicentang wajib memiliki nominal minimal 0.01 dan tanggal jatuh tempo; menyimpan aset akan membuat atau memperbarui baris <code>AssetTax</code> berstatus pending.',
                    ],
                    [
                        'q' => 'Bagaimana perhitungan denda pajak dan status overdue?',
                        'a' => '<code>TaxPenaltyService</code> mengubah pajak pending yang melewati <code>due_date</code> menjadi overdue, lalu menghitung denda berdasarkan pengaturan jenis pajak: jika <code>has_penalty</code> false maka denda 0; jika tipe percentage maka dihitung harian atau bulanan dari <code>tax_amount</code> dan <code>penalty_percentage</code>; jika tipe fixed maka <code>penalty_percentage</code> dipakai sebagai nominal denda tetap. Hasil disimpan di <code>penalty_amount</code>, <code>overdue_days</code>, dan <code>penalty_calculation</code>.',
                    ],
                    [
                        'q' => 'Kapan pengingat dan update denda pajak berjalan?',
                        'a' => 'Command <code>tax:update-penalties</code> memperbarui status overdue, menghitung denda, dan mengirim notifikasi pajak yang baru melewati jatuh tempo kemarin. Command <code>tax:send-reminders</code> mengirim notifikasi untuk pajak pending yang jatuh tempo dalam jendela <code>reminder_days</code> jenis pajak (default 30 hari) ke pengguna dengan permission <code>view_any_asset::tax</code> dan ke user pemilik aset jika ada. Keduanya perlu dijadwalkan lewat cron <code>schedule:run</code> di server.',
                    ],
                    [
                        'q' => 'Bagaimana mencatat pembayaran pajak aset?',
                        'a' => 'Buka Aset > Pajak Aset lalu aksi bayar untuk pajak terkait. Form <code>TaxPayForm</code> meminta tanggal pembayaran (tidak boleh setelah hari ini), catatan opsional, dan bukti opsional PDF/JPG/JPEG/PNG/WebP maksimal 5 MB. Setelah disimpan, <code>payment_status</code> menjadi paid, <code>payment_date</code> dan <code>paid_by</code> terisi, dan bukti tersimpan di media collection <code>payment_proofs</code> aset pajak.',
                    ],
                ],
            ],
            [
                'id' => 'faq-agenda',
                'title' => 'Agenda & Kegiatan',
                'description' => 'Kalender, penugasan, pengulangan, bukti penyelesaian, tautan publik, dan agenda otomatis.',
                'items' => [
                    [
                        'q' => 'Apa saja fitur halaman Agenda & Kegiatan?',
                        'a' => 'Halaman agenda menampilkan kalender bulanan, daftar agenda hari terpilih, daftar Agenda Bulan Ini, filter pencarian/kategori/status/petugas, quick list agenda terlambat atau mendatang lewat query string <code>period=today|week|overdue</code>, dan badge jumlah agenda hari ini di menu. Kategori, status, prioritas, dan tipe pengulangan didefinisikan sebagai konstanta di model <code>Agenda</code>.',
                    ],
                    [
                        'q' => 'Siapa yang bisa melihat dan ditugaskan pada agenda?',
                        'a' => 'Agenda memiliki relasi many-to-many <code>assignees</code> ke pengguna. Pengguna dengan <code>view_all_agenda</code> atau role manajemen melihat seluruh agenda; pengguna biasa hanya melihat agenda yang ditugaskan kepadanya lewat scope <code>visibleTo()</code>. Dropdown petugas memakai scope <code>agendaAssignable()</code>: pengguna terverifikasi (email_verified_at terisi) dengan role yang termasuk <code>User::AGENDA_ASSIGNABLE_ROLES</code>.',
                    ],
                    [
                        'q' => 'Bagaimana aturan pengulangan agenda?',
                        'a' => '<code>AgendaRecurrence::dates()</code> mendukung <code>none</code>, <code>daily</code>, <code>weekly</code>, <code>biweekly</code>, <code>monthly</code>, <code>yearly</code>, dan <code>custom</code> dengan interval 1 sampai 365 serta unit day/week/month/year. Tanggal akhir <code>recurrence_until</code> wajib diisi untuk semua pengulangan dan harus setelah tanggal mulai. Jumlah kemunculan dibatasi <code>MAX_OCCURRENCES = 120</code> dan perhitungan bulan/tahun memakai <code>addMonthsNoOverflow</code>/<code>addYearsNoOverflow</code> agar tanggal 31 tidak melompat aneh.',
                    ],
                    [
                        'q' => 'Apa syarat menandai agenda selesai dan bagaimana membukanya kembali?',
                        'a' => 'Penyelesaian agenda meminta catatan penyelesaian minimal 10 karakter dan foto bukti maksimal 5 MB. Bukti disimpan privat dan tampil di detail agenda. Aksi Buka Kembali hanya diizinkan untuk manajer agenda dan akan membersihkan bukti penyelesaian yang tersimpan di database dan storage; keputusan keamanan ini dibatasi agar staf tidak bisa membatalkan penyelesaian sembarangan.',
                    ],
                    [
                        'q' => 'Bagaimana tautan publik agenda bekerja dan apa yang ditampilkan?',
                        'a' => 'Manajer agenda dapat membuat tautan publik lewat tombol Bagikan; sistem menghasilkan token acak panjang dan halaman publik di <code>/agenda/{token}</code>. Halaman publik tidak menampilkan bukti penyelesaian, daftar petugas, atau tautan internal. Tautan dapat dicabut kapan saja dari aplikasi, dan jika agenda dihapus tautan otomatis tidak berlaku. Pembuatan dan pencabutan tautan dicatat di log aktivitas.',
                    ],
                    [
                        'q' => 'Agenda otomatis dari modul lain dibuat untuk record apa saja?',
                        'a' => '<code>AgendaAutoCreator</code> memetakan model <code>AssetRequests</code>, <code>AssetPurchase</code>, <code>AssetMutation</code>, <code>AssetMonitoring</code>, <code>AssetMaintenance</code>, <code>AssetDisposal</code>, <code>AssetTax</code>, <code>FuelBalance</code>, <code>FuelTransaction</code>, <code>ObWorkReport</code>, <code>PettyCashDeposit</code>, dan <code>PettyCashExpense</code> ke label agenda. Agenda otomatis disimpan dengan <code>related_type</code> dan <code>related_id</code>, kategori <code>pajak</code> untuk AssetTax dan <code>kegiatan</code> untuk lainnya, status planned, prioritas normal, reminder 1 hari, dan assignee bila dapat ditentukan. Record dibuat hanya sekali untuk pasangan related yang sama, termasuk mengecek record yang sudah di-soft delete.',
                    ],
                    [
                        'q' => 'Kenapa input aset baru tidak selalu membuat agenda?',
                        'a' => 'Pembuatan aset, penempatan awal, dan sinkronisasi pajak dari form aset dijalankan di dalam <code>AgendaAutoCreator::withoutAutoAgenda()</code>. Tujuannya agar input data aset tidak menghasilkan agenda ganda atau agenda yang tidak relevan. Agenda tetap bisa dibuat manual dari modul Agenda & Kegiatan.',
                    ],
                    [
                        'q' => 'Filter dan URL apa saja yang didukung halaman agenda?',
                        'a' => 'Property <code>q</code>, <code>category</code>, <code>status</code>, <code>assignee</code>, dan <code>month</code> memakai atribut Livewire <code>#[Url]</code>, sehingga filter bisa dibagikan lewat query string. Halaman juga membaca query <code>period</code> dan <code>date</code> saat mount untuk membuka tampilan hari, minggu, atau overdue secara langsung. Filter aktif otomatis membuka panel filter.',
                    ],
                ],
            ],
            [
                'id' => 'faq-facility',
                'title' => 'Facility Care & Pengaduan Fasilitas',
                'description' => 'Laporan pekerjaan, pengaduan, penugasan petugas, penyelesaian, dan formulir internal.',
                'items' => [
                    [
                        'q' => 'Apa perbedaan tipe Pekerjaan dan Pengaduan pada Laporan Facility Care?',
                        'a' => 'Model <code>ObWorkReport</code> menyimpan <code>report_type</code> bernilai <code>task</code> (Pekerjaan) atau <code>complaint</code> (Pengaduan). Keduanya memakai tabel dan daftar yang sama dengan filter tipe; pengaduan dapat berasal dari aplikasi maupun dari tautan internal <code>Internal\\FacilityComplaintForm</code> yang menandai <code>source = internal_form</code>. Laporan pengaduan tidak membuat agenda otomatis, sedangkan laporan pekerjaan dari aplikasi dapat membuat agenda lewat trait <code>CreatesAgenda</code>.',
                    ],
                    [
                        'q' => 'Siapa yang dapat melihat laporan Facility Care?',
                        'a' => 'Scope <code>visibleTo()</code> pada <code>ObWorkReport</code> membatasi pengguna biasa ke laporan yang ditugaskan kepadanya atau yang ia buat. Manajer fasilitas (<code>User::isFacilityManager()</code>) melihat seluruh laporan; kriteria manajer mencakup permission <code>view_all_facility_care</code> atau role super_admin, admin, kasubag, kabag, direksi, kanit, kacab, kasie_teknis, dan kasie_umum. Pengguna dengan role <code>staff_ob</code> dan tanpa role admin lain secara default difilter ke laporannya sendiri saat halaman dibuka.',
                    ],
                    [
                        'q' => 'Apa saja kategori laporan dan status yang tersedia?',
                        'a' => 'Kategori laporan: <code>kebersihan</code>, <code>pemeliharaan</code>, <code>konsumsi</code>, <code>keamanan</code>, <code>administrasi</code>, dan <code>lainnya</code>. Status: <code>pending</code>, <code>in_progress</code>, dan <code>completed</code>. Komponen juga mencatat <code>completed_at</code>, <code>completed_by</code>, dan <code>completion_notes</code> saat pekerjaan diselesaikan.',
                    ],
                    [
                        'q' => 'Siapa yang boleh menyelesaikan laporan dan apa efeknya?',
                        'a' => 'Method <code>canBeCompletedBy(User)</code> mengizinkan manajer fasilitas, atau pengguna yang ditugaskan/pembuat laporan yang juga memiliki permission <code>complete_facility_care</code>, selama status belum completed. Menyelesaikan laporan mengisi status completed, waktu, petugas penyelesai, dan catatan; aksi ini tercatat di log aktivitas (event completed). Laporan yang sudah selesai tidak bisa diselesaikan lagi.',
                    ],
                    [
                        'q' => 'Bagaimana notifikasi penugasan laporan fasilitas dikirim?',
                        'a' => 'Saat laporan ditugaskan ke pengguna melalui <code>FacilityReportAssigner</code>, penerima menerima notifikasi database <code>FacilityReportAssignedNotification</code>. Notifikasi tampil di area bawah navbar lewat komponen <code>Notifications\\NotificationStrip</code>, lengkap dengan tautan internal yang divalidasi. Pesan dan tautan ini juga tercatat dalam data notifikasi Laravel.',
                    ],
                    [
                        'q' => 'Bagaimana foto laporan Facility Care disimpan dan diakses?',
                        'a' => 'Foto laporan disimpan di disk <code>local</code> melalui <code>ImageUpload</code> dengan batas sisi 1600 px untuk foto dari form internal, dan diakses lewat route berizin <code>app.ob-reports.photo</code>. Form pengaduan internal menerima foto opsional JPG/JPEG/PNG/WebP maksimal 4 MB; laporan dari aplikasi mengikuti validasi unggah komponen. Saat laporan dihapus, file foto ikut dihapus.',
                    ],
                ],
            ],
            [
                'id' => 'faq-atk',
                'title' => 'ATK & Stok FIFO',
                'description' => 'Master barang ATK, barcode, batch FIFO, pengambilan, pembatalan riwayat, dan laporan.',
                'items' => [
                    [
                        'q' => 'Data apa saja yang disimpan untuk barang ATK?',
                        'a' => 'Model <code>AtkItem</code> menyimpan nama, barcode, kategori, satuan, stok, stok minimum, harga, catatan, dan pembuat. Barcode otomatis dibuat dengan format <code>ATK-00001</code> jika kosong, unik termasuk terhadap record soft delete. Barang dengan <code>min_stock</code> lebih dari 0 dianggap menipis bila stok kurang atau sama dengan <code>min_stock</code>; jika 0 memakai ambang global <code>atk_low_stock_threshold</code> dari Pengaturan Umum (default 5).',
                    ],
                    [
                        'q' => 'Bagaimana stok FIFO dan lot stok bekerja?',
                        'a' => 'Setiap stok masuk membuat <code>AtkStockLot</code> dengan tanggal terima, quantity, dan remaining. Pengambilan (type out) memakai <code>AtkStockLots::consumeFifo()</code> yang mengurangi lot berurutan dari <code>received_date</code> tertua, lalu <code>created_at</code>, lalu <code>id</code>. <code>reconcile()</code> menjaga total remaining lot sama dengan stok barang; jika ada selisih stok lama tanpa lot, dibuat lot saldo awal bertanggal created_at barang. Jika lot melebihi stok, kelebihan dikurangi dari lot terbaru.',
                    ],
                    [
                        'q' => 'Kenapa ada peringatan untuk menghabiskan stok lama sebelum restock?',
                        'a' => 'Karena sistem memakai FIFO, menambah batch baru saat batch lama masih tersisa akan membuat pengambilan berikutnya tetap mengambil batch lama lebih dulu. UI menampilkan peringatan agar pengguna menyelesaikan sisa batch lama atau memeriksa kondisi fisik sebelum mencatat stok masuk baru; perhitungannya memakai sisa lot aktif untuk barang tersebut.',
                    ],
                    [
                        'q' => 'Bagaimana cara pengambilan ATK lewat scan barcode dan keranjang?',
                        'a' => 'Halaman Stok & Pengambilan menyediakan input scan barcode/QR, pemilih barang manual yang dapat dicari, dan keranjang pengambilan berisi quantity per barang. Saat menyimpan, sistem memvalidasi stok tersedia, mengurangi stok, memotong lot FIFO, dan membuat record <code>AtkStockMovement</code> type out berisi pengambil, pegawai, bagian, tujuan, catatan, foto bukti, tanggal, dan sumber (app atau internal_form). Stock movement bertipe in menambah stok dan membuat lot baru.',
                    ],
                    [
                        'q' => 'Bagaimana aturan menghapus riwayat stok (single dan bulk)?',
                        'a' => 'Hanya Super Admin dengan konfirmasi password yang dapat menghapus riwayat stok, lewat <code>DeleteAtkStockMovementAction</code>. Menghapus riwayat pengambilan (out) mengembalikan quantity ke stok barang dan mengisi ulang lot dengan urutan reverse FIFO (lot terbaru dulu) lalu reconcile. Menghapus stok masuk (in) hanya boleh jika stok barang saat ini masih mencukupi quantity masuk; stok dikurangi, lot terkait dihapus, lalu reconcile. Bulk delete berjalan dalam transaksi sehingga gagal satupun akan rollback seluruh penghapusan.',
                    ],
                    [
                        'q' => 'Bagaimana formulir internal pengambilan ATK bekerja?',
                        'a' => 'Formulir di <code>/internal/atk/{token}</code> memakai token rahasia dari Pengaturan Tautan Internal dan dapat dimatikan atau diberi tanggal kedaluwarsa. Validasi meminta barang, quantity maksimal <code>INTERNAL_ATK_MAX_QUANTITY</code> (default 20), nama pengambil, catatan, dan foto bukti wajib JPG/JPEG/PNG/WebP maksimal 5 MB. Ada rate limit per IP (default 30 per jam), minimal waktu pengisian form (default 2 detik), dan kuota harian opsional <code>INTERNAL_ATK_DAILY_PUBLIC_QUANTITY_CAP</code> untuk quantity dari formulir internal. Pengambilan tercatat sebagai movement dengan source <code>internal_form</code>, bukan atas nama user aplikasi.',
                    ],
                    [
                        'q' => 'Laporan ATK apa saja yang tersedia?',
                        'a' => 'Tersedia Laporan Stok (filter cari, kategori, status stok aman/menipis/habis, ringkasan jenis barang, total unit, nilai persediaan, barang perlu perhatian), Laporan Riwayat Stok Masuk (filter tanggal dan pencarian, ringkasan transaksi, total unit, batch aktif, sisa batch FIFO), dan Laporan Pengambilan (analisa per tanggal, barang, pengambil, keperluan, bukti foto). Semuanya memiliki ekspor PDF melalui <code>ExportPdfController</code> dan route <code>export.atk-stock</code>, <code>export.atk-stock-in</code>, <code>export.atk-pickups</code>.',
                    ],
                    [
                        'q' => 'Bagaimana label QR ATK dicetak?',
                        'a' => 'Halaman Daftar Barang ATK menyediakan aksi cetak QR per barang dan bulk untuk barang terpilih; route <code>app.atk.qr-bulk</code> menerima GET/POST dan menghasilkan halaman label siap cetak. Label dapat dipindai di halaman Stok & Pengambilan untuk mempercepat input barang. Pastikan barcode unik dan tidak bentrok dengan data soft delete.',
                    ],
                ],
            ],
            [
                'id' => 'faq-bbm',
                'title' => 'Kas BBM',
                'description' => 'Deposit, transaksi BON, verifikasi SPJ, kendaraan, saldo, dan laporan BBM.',
                'items' => [
                    [
                        'q' => 'Bagaimana struktur master BBM?',
                        'a' => 'Master BBM terdiri dari <code>FuelType</code> (jenis BBM seperti Premium, Solar, Kekeringan dengan batas <code>max_deposit</code>), <code>Fuel</code> (produk dalam jenis BBM dengan harga dan satuan), <code>FuelVehicleType</code> (misal Roda Dua, Roda Empat), dan <code>FuelVehicle</code> (kendaraan dengan relasi tipe kendaraan dan opsional jenis BBM). Semuanya dikelola lewat menu Kas BBM > Master BBM sesuai permission masing-masing.',
                    ],
                    [
                        'q' => 'Bagaimana aturan deposit dan kapasitas saldo BBM?',
                        'a' => '<code>FuelLedgerService::createDeposit()</code> memvalidasi nominal lebih dari nol dan tanggal tidak melewati hari ini. Jika <code>max_deposit</code> jenis BBM lebih dari 0, nominal deposit tidak boleh melebihi kapasitas yang tersedia, yaitu <code>max_deposit</code> dikurangi <code>remaining_balance</code> saldo terakhir. Setiap perubahan deposit memanggil <code>recalculate()</code> untuk menghitung ulang seluruh <code>remaining_balance</code> dari urutan tanggal dan id deposit serta total transaksi per balance.',
                    ],
                    [
                        'q' => 'Bagaimana transaksi BBM mengurangi saldo dan apa itu status BON?',
                        'a' => 'Transaksi divalidasi agar produk BBM sesuai jenis BBM, kendaraan sesuai jenis BBM jika terdaftar, harga produk lebih dari 0, nominal lebih dari 0, tanggal tidak melewati hari ini, dan nominal tidak melebihi sisa saldo. Transaksi baru disimpan dengan status BON dan langsung mengurangi saldo. <code>volume</code> dihitung dari nominal dibagi harga produk. Transaksi BON boleh diedit selama belum diverifikasi; setelah verifikasi SPJ, transaksi terkunci dan tidak bisa diedit.',
                    ],
                    [
                        'q' => 'Bagaimana verifikasi SPJ BBM dilakukan?',
                        'a' => 'Pengguna dengan permission <code>verify_fuel::transaction</code> membuka tab BON di halaman Transaksi BBM, memilih transaksi, lalu mengunggah foto nota/struk dan form permintaan BBM yang sudah disetujui. Setelah disimpan, status berubah menjadi selesai, file SPJ tersimpan, transaksi terkunci, dan aksi diverifikasi dicatat di log aktivitas. Dokumen SPJ dapat diunduh melalui route <code>app.fuel.transactions.spj-document</code> dan laporan PDF transaksi tersedia.',
                    ],
                    [
                        'q' => 'Kenapa saldo bisa berbeda setelah edit atau delete?',
                        'a' => 'Semua mutasi deposit dan transaksi memanggil perhitungan ulang ledger per jenis BBM. Jika ada koreksi tanggal atau nominal, urutan saldo dihitung ulang sehingga saldo akhir konsisten. Transaksi/ deposit yang dihapus dipindahkan ke tabel arsip <code>DeletedFuelTransaction</code> (dan <code>DeletedPettyCashExpense</code> untuk kas kecil) agar jejak penghapusan tetap tersedia. Pastikan tanggal transaksi tidak mendahului deposit jika ingin saldo tidak negatif pada periode tersebut.',
                    ],
                    [
                        'q' => 'Bagaimana peringatan saldo BBM menipis bekerja?',
                        'a' => 'Ambang batas diatur di <code>GeneralSettings.fuel_low_balance_threshold</code>; jika nilainya 0 atau negatif, peringatan dimatikan. <code>LowBalanceService::fuelAlerts()</code> memeriksa saldo terbaru tiap jenis BBM; jika saldo kurang atau sama dengan ambang, state menjadi menipis atau habis. <code>LowBalanceNotifier::checkFuel()</code> mengirim notifikasi database <code>LowCashBalanceNotification</code> ke pengguna dengan permission <code>view_any_fuel</code> dan dedupe per jenis BBM, state, dan 24 jam terakhir.',
                    ],
                    [
                        'q' => 'Kapan command pemeriksaan saldo menipis berjalan?',
                        'a' => 'Command <code>cash:check-low-balance</code> dijadwalkan harian pukul 07:15 di <code>App\\Console\\Kernel</code> dan memeriksa kas kecil serta seluruh jenis BBM. Selain itu, setelah transaksi atau pengeluaran yang membuat saldo mencapai ambang, <code>LowBalanceNotifier</code> dipanggil langsung sehingga notifikasi muncul tanpa menunggu command harian. Pastikan cron <code>php artisan schedule:run</code> aktif setiap menit di server.',
                    ],
                    [
                        'q' => 'Apa saja laporan dan dokumen BBM?',
                        'a' => 'Tersedia buku kas BBM, rekap saldo, laporan transaksi, detail transaksi PDF per transaksi, transaksi per kendaraan PDF, surat permintaan BBM per balance PDF, serta pengaturan dokumen perusahaan dan tanda tangan pejabat di Kas BBM > Pengaturan Dokumen / Tanda Tangan. Route laporan berada di prefix <code>app/fuel/reports</code> dan membutuhkan permission BBM yang sesuai.',
                    ],
                    [
                        'q' => 'Bagaimana arsip transaksi BBM diakses?',
                        'a' => 'Transaksi yang dihapus dari daftar aktif tersimpan di tabel arsip dan dapat dilihat pengguna berizin melalui halaman Arsip Transaksi (<code>app.fuel.transactions.archive</code>) dengan permission <code>view_any_fuel::transaction</code>. Penghapusan asli tetap membutuhkan permission hapus yang secara kebijakan hanya dimiliki Super Admin dan meminta konfirmasi password.',
                    ],
                ],
            ],
            [
                'id' => 'faq-petty-cash',
                'title' => 'Kas Kecil',
                'description' => 'Pengisian kas, pengeluaran BON, verifikasi SPJ, batas saldo, arsip, dan laporan.',
                'items' => [
                    [
                        'q' => 'Bagaimana saldo kas kecil dihitung?',
                        'a' => '<code>PettyCashLedgerService::balance()</code> menghitung total seluruh <code>PettyCashDeposit.amount</code> dikurangi total seluruh <code>PettyCashExpense.amount</code>, dibulatkan 2 desimal. Tidak ada tabel saldo terpisah; saldo selalu dihitung dari ledger. Karena itu perubahan atau penghapusan deposit divalidasi agar saldo tidak pernah negatif dan seluruh operasi ledger memakai lock transaksi.',
                    ],
                    [
                        'q' => 'Kapan kas kecil bisa diisi dan apa batas maksimalnya?',
                        'a' => 'Pengisian kas divalidasi nominal lebih dari nol, tanggal tidak boleh setelah hari ini, dan jika <code>petty_cash_max_balance</code> lebih dari 0 maka deposit tidak boleh melebihi kapasitas <code>max_balance</code> dikurangi saldo saat ini (ditambah nominal deposit yang sedang diedit). Jika <code>petty_cash_max_balance</code> bernilai 0 atau negatif, kapasitas deposit tidak dibatasi. Nomor deposit dibuat otomatis berdasarkan tanggal.',
                    ],
                    [
                        'q' => 'Bagaimana pengeluaran kas kecil dan status BON bekerja?',
                        'a' => 'Pengeluaran baru divalidasi kategori aktif, nominal lebih dari nol, tanggal valid, dan saldo cukup, lalu disimpan dengan status BON. BON langsung mengurangi saldo kas kecil tetapi belum selesai administrasi. Setelah diverifikasi SPJ dengan foto nota dan dokumen permintaan, status berubah menjadi Selesai. Pengeluaran hanya dapat diedit/dihapus selama masih BON dan sesuai permission.',
                    ],
                    [
                        'q' => 'Bagaimana verifikasi SPJ kas kecil dilakukan?',
                        'a' => 'Di halaman Kas Kecil > Pengeluaran Kas, buka tab BON, pilih baris pengeluaran, lalu klik Verifikasi. Pengguna harus memiliki permission <code>verify_petty_cash::expense</code>. Form verifikasi menerima foto nota/struk dan dokumen permintaan; setelah disimpan status menjadi Selesai dan transaksi terkunci. Dokumen SPJ dapat diunduh lewat route <code>app.petty-cash.expenses.spj-document</code>. Aksi verifikasi dicatat di log aktivitas.',
                    ],
                    [
                        'q' => 'Kenapa deposit atau pengeluaran tidak bisa dihapus?',
                        'a' => 'Penghapusan deposit ditolak jika saldo kas kecil setelah dikurangi nominal deposit menjadi negatif. Penghapusan pengeluaran yang sudah Selesai (SPJ) juga dibatasi; hanya pengeluaran berstatus BON yang bisa dibatalkan sesuai aturan ledger. Selain itu penghapusan selalu membutuhkan permission hapus yang hanya dimiliki Super Admin dan konfirmasi password. Record yang dihapus diarsipkan ke <code>DeletedPettyCashExpense</code> untuk kebutuhan audit.',
                    ],
                    [
                        'q' => 'Apakah kas kecil punya batas saldo menipis dan notifikasi?',
                        'a' => 'Ya, ambang <code>petty_cash_low_balance_threshold</code> diatur di Pengaturan Umum; nilai 0 atau negatif mematikan peringatan. Jika saldo kurang atau sama dengan ambang, <code>LowBalanceService</code> menampilkan status menipis/habis dan <code>LowBalanceNotifier</code> mengirim notifikasi database ke pengguna dengan permission <code>view_any_petty_cash</code> dengan dedupe per state 24 jam. Peringatan juga dapat dipicu langsung setelah pengeluaran baru.',
                    ],
                    [
                        'q' => 'Laporan dan arsip kas kecil apa saja yang tersedia?',
                        'a' => 'Tersedia buku kas kas kecil, laporan deposit, laporan pengeluaran, detail pengeluaran PDF per transaksi, surat pengisian kas per deposit, dan halaman SPJ (<code>app.petty-cash.spj.index</code>). Pengeluaran yang dihapus dapat dilihat di halaman Arsip Pengeluaran dengan permission lihat pengeluaran kas kecil. Semua route laporan berada di prefix <code>app/petty-cash/reports</code>.',
                    ],
                ],
            ],
            [
                'id' => 'faq-pegawai',
                'title' => 'Kepegawaian & Organisasi',
                'description' => 'Direktori pegawai, master organisasi, dan relasi pegawai dengan modul lain.',
                'items' => [
                    [
                        'q' => 'Apa bedanya halaman Pegawai di Panel Aplikasi dan Panel Admin?',
                        'a' => 'Halaman Kepegawaian > Pegawai di Panel Aplikasi adalah direktori read-only untuk melihat data pegawai dan riwayat keterkaitannya, tanpa tombol tambah/edit/hapus. Pengelolaan data induk pegawai (tambah, edit, hapus, buat akun pengguna) dilakukan di Panel Admin > Pegawai oleh Super Admin dengan permission pegawai.',
                    ],
                    [
                        'q' => 'Riwayat apa saja yang bisa dilihat di detail pegawai?',
                        'a' => 'Detail pegawai menampilkan riwayat kepunyaan aset, pengambilan ATK, kas kecil, dan permintaan bahan bakar yang terkait dengan pegawai tersebut. Data ini membantu audit internal dan penelusuran tanggung jawab tanpa membuka modul satu per satu. Tampilan mengikuti izin modul masing-masing.',
                    ],
                    [
                        'q' => 'Data pegawai apa saja yang wajib diisi?',
                        'a' => 'Model <code>Employee</code> menyimpan <code>nippam</code>, nama, jenis lokasi kerja (<code>pusat</code> atau unit), departemen, sub departemen, jabatan, cabang/unit, nomor telepon, email, dan status terkait akun pengguna. Relasi ke departemen, jabatan, dan cabang memakai master organisasi; validasi form memastikan referensi yang dipilih ada di master.',
                    ],
                    [
                        'q' => 'Apa isi master organisasi?',
                        'a' => 'Master organisasi terdiri dari <strong>Bagian</strong> (<code>MasterDepartments</code>), <strong>Sub Bagian</strong> (<code>MasterSubDepartments</code>), <strong>Jabatan</strong> (<code>MasterEmployeePosition</code>), dan <strong>Cabang & Unit</strong> (<code>MasterCabangUnit</code>). Keempatnya dikelola di Panel Admin dan dipakai oleh form pegawai, filter laporan, serta dropdown penanggung jawab aset. Perubahan master membersihkan cache <code>MasterOptions</code> lewat event model.',
                    ],
                    [
                        'q' => 'Kenapa pegawai tidak bisa dihapus?',
                        'a' => 'Penghapusan pegawai dapat gagal jika data masih direferensikan oleh record lain seperti aset, mutasi, atau transaksi. <code>EmployeesIndex</code> menangkap kegagalan tersebut dan menampilkan pesan bahwa pegawai masih terhubung dengan data lain. Selesaikan atau pindahkan referensi terlebih dahulu; aksi hapus massal juga melewati pegawai yang masih terkait dan melaporkan jumlah yang dilewati.',
                    ],
                ],
            ],
            [
                'id' => 'faq-log-audit',
                'title' => 'Log Aktivitas, Exception & Audit',
                'description' => 'Perbedaan dua halaman log aktivitas, isi log, exception, dan monitoring formulir internal.',
                'items' => [
                    [
                        'q' => 'Apa bedanya Log Aktivitas di Panel Admin dan Aktivitas Saya di profil?',
                        'a' => 'Panel Admin > Log Aktivitas (<code>/app/admin/activity-logs</code>) menampilkan aktivitas <strong>seluruh pengguna</strong>; wajib memilih tanggal sebelum data dimuat; filter q, jenis log, event, subjek, tanggal; dapat diurutkan; detail modal; dan hapus massal bagi yang punya permission hapus aktivitas. Menu profil > Aktivitas Saya (<code>/app/activity-log</code>) memakai <code>causedBy(auth()->user())</code> sehingga hanya menampilkan aktivitas akun yang sedang login, dengan filter pencarian, jenis log, event, subjek, rentang tanggal, pilihan baris 10/25/50/100, dan cetak PDF aktivitas sendiri.',
                    ],
                    [
                        'q' => 'Kenapa di Panel Admin Log Aktivitas harus pilih tanggal dulu?',
                        'a' => 'Halaman sengaja tidak memuat log secara otomatis agar query tabel besar tetap ringan. Sebelum tombol Tampilkan ditekan, halaman menampilkan petunjuk memilih tanggal. Tanggal wajib diisi dan filter diterapkan dengan <code>whereDate(&#39;created_at&#39;, date)</code>. Aktivitas Saya juga mewajibkan rentang tanggal awal dan akhir dengan validasi tanggal akhir tidak boleh sebelum tanggal awal.',
                    ],
                    [
                        'q' => 'Aktivitas apa saja yang tercatat di activity_log?',
                        'a' => 'Model yang memakai trait Spatie <code>LogsActivity</code> antara lain <code>Asset</code>, <code>AssetRequests</code>, <code>AssetPurchase</code>, <code>AssetTax</code>, <code>AssetRequestItem</code>, <code>Employee</code>, dan <code>User</code>; perubahan field terpilih tercatat sebagai created/updated/deleted. Komponen dan service penting memanggil <code>AdminActivity::log()</code> untuk aksi administratif seperti pengaturan, role, user, dokumen, verifikasi SPJ, penghapusan massal, internal form, dan lain-lain. <code>DeletionAuditObserver</code> mencatat penghapusan model yang tidak memakai LogsActivity. Keputusan edit/approval permintaan juga dicatat di channel log <code>request</code>.',
                    ],
                    [
                        'q' => 'Bagaimana detail log aktivitas ditampilkan?',
                        'a' => 'Setiap baris menampilkan jenis log, event, deskripsi, subjek (class dan ID), pelaku (causer, atau Sistem jika null), dan waktu. Tombol detail membuka modal <code>openView()</code> yang menampilkan properti <code>old</code> dan <code>attributes</code> terpisah, serta properti lain dalam format JSON. Data causer dimuat dengan eager load <code>with(&#39;causer&#39;)</code> untuk menghindari query berulang.',
                    ],
                    [
                        'q' => 'Siapa yang boleh menghapus log aktivitas dan bagaimana perlindungannya?',
                        'a' => 'Penghapusan log aktivitas membutuhkan permission <code>delete_activity</code> yang secara kebijakan hanya diberikan ke Super Admin, ditambah konfirmasi password lewat password gate karena method <code>bulkDelete</code> termasuk daftar method sensitif (<code>PasswordConfirmation::PROTECTED_LIVEWIRE_METHODS</code>). Penghapusan massal sendiri dicatat sebagai aktivitas baru dengan deskripsi log aktivitas dihapus massal dan jumlah record.',
                    ],
                    [
                        'q' => 'Apa itu Exception Record dan bagaimana cara menindaklanjutinya?',
                        'a' => 'Exception handler aplikasi menyimpan error ke tabel <code>exception_records</code> berisi tipe exception, kode, message, file, line, trace, method, path, query, body, cookies, headers, IP, dan user terkait bila ada. Panel Admin > Exception menampilkan daftar dengan filter dan modal detail; pengguna membutuhkan permission <code>view_any_exception</code> untuk melihat dan <code>delete_exception</code> untuk menghapus. Gunakan data ini bersama <code>storage/logs/laravel.log</code> saat investigasi error produksi.',
                    ],
                    [
                        'q' => 'Apa itu Monitoring Form Internal?',
                        'a' => 'Halaman/form internal (Pengaduan Fasilitas dan Pengambilan ATK) mencatat event <code>access</code>, <code>submission</code>, dan <code>blocked</code> ke tabel <code>internal_form_events</code> lengkap dengan form, IP, user agent, nama, referensi, dan detail ringkas. Event access dibatasi satu per 60 detik per IP per form dan blocked satu per 300 detik memakai cache agar tidak membanjiri tabel. Dashboard Admin menampilkan grafik dan daftar aktivitas formulir internal dengan pilihan rentang 1/6/12/24 jam.',
                    ],
                    [
                        'q' => 'Apakah ada pembersihan otomatis data audit?',
                        'a' => 'Scheduler harian pukul 03:10 menghapus <code>internal_form_events</code> yang lebih lama dari 30 hari. Activity log dan exception record tidak dihapus otomatis oleh scheduler; bersihkan secara manual melalui UI atau kebijakan retensi yang disepakati. Paket activitylog memiliki konfigurasi <code>delete_records_older_than_days</code> 365 untuk command pembersihan bawaan paket bila dijalankan manual.',
                    ],
                ],
            ],
            [
                'id' => 'faq-pengaturan',
                'title' => 'Pengaturan Sistem & Tautan Internal',
                'description' => 'Pengaturan umum, mail, tautan internal, dan mekanisme password admin.',
                'items' => [
                    [
                        'q' => 'Apa saja yang diatur di Pengaturan Umum?',
                        'a' => '<code>GeneralSettings</code> menyimpan brand_name, brand_logo, brand_logoHeight, site_active, site_favicon, site_theme (array warna primary, secondary, gray, success, danger, info, warning), atk_low_stock_threshold, petty_cash_max_balance, petty_cash_low_balance_threshold, dan fuel_low_balance_threshold. Halaman Pengaturan Umum dibuka dengan permission <code>page_ManageGeneral</code> dan setiap penyimpanan dicatat ke activity log.',
                    ],
                    [
                        'q' => 'Bagaimana upload logo dan favicon bekerja?',
                        'a' => 'Logo diunggah lewat <code>GeneralSettingsPage</code> dengan validasi gambar JPG/JPEG/PNG/WebP maksimal 2 MB. Saat <code>updatedLogoUpload()</code> dipanggil, sistem langsung menyimpan logo baru ke disk public folder <code>brand</code> dengan <code>ImageUpload::store(..., 512, 90)</code>, menghapus logo lama jika ada, menyimpan setting, dan mengirim event <code>brand-logo-updated</code>. Tombol hapus logo menghapus file dan mengosongkan setting.',
                    ],
                    [
                        'q' => 'Kenapa menyimpan Pengaturan Umum, Mail, Role, atau Tautan Internal meminta password?',
                        'a' => 'Halaman-halaman tersebut memakai modal password bawaan komponen dengan field <code>adminPassword</code> dan validasi <code>current_password</code> di server. Jika field kosong, komponen hanya menampilkan modal; setelah password terisi, validasi password dan aturan form dijalankan dalam validasi yang sama. Password salah menghasilkan error pada field <code>adminPassword</code>, dan setiap perubahan yang berhasil dicatat di activity log.',
                    ],
                    [
                        'q' => 'Apa isi pengaturan mail dan bagaimana mengujinya?',
                        'a' => '<code>MailSettings</code> menyimpan from_address, from_name, driver (smtp, mailgun, ses, postmark), host, port 1-65535, encryption ssl/tls, timeout 1-300 detik, username, password, local_domain. Username dan password termasuk field terenkripsi. Form Pengaturan Mail menyediakan tombol kirim email uji ke alamat yang diinput; pengiriman memakai konfigurasi yang sedang diisi tanpa harus disimpan dulu. Error SMTP hanya ditampilkan sebagai pesan generik dan detailnya masuk log aplikasi.',
                    ],
                    [
                        'q' => 'Bagaimana tautan internal Pengaduan Fasilitas dan Pengambilan ATK diatur?',
                        'a' => 'Panel Admin > Tautan Internal mengatur enabled dan expires_at untuk form <code>complaint</code> dan <code>atk</code>, serta menyimpan token rahasia 64 karakter. Form hanya dapat diakses jika token cocok (<code>hash_equals</code>), enabled true, belum kedaluwarsa, dan IP pengunjung diizinkan bila <code>INTERNAL_FORMS_ALLOWED_IPS</code> diisi. Rotasi token mengacak ulang token dan mengosongkan expiry, membutuhkan konfirmasi password, dan langsung membatalkan tautan lama karena <code>InternalFormAccess</code> membaca token langsung dari tabel settings tanpa cache.',
                    ],
                    [
                        'q' => 'Kenapa tautan internal menolak akses atau membalas 403/404?',
                        'a' => 'Periksa urutan berikut: token di URL sama dengan token aktif, form enabled, tanggal kedaluwarsa belum lewat, IP klien termasuk daftar <code>INTERNAL_FORMS_ALLOWED_IPS</code> jika diisi, dan rate limit per IP belum habis. Form juga menolak pengiriman terlalu cepat (<code>min_fill_seconds</code> default 2 detik) dan mendeteksi honeypot untuk bot. Event akses yang ditolak dicatat sebagai blocked di monitor form internal.',
                    ],
                    [
                        'q' => 'Apakah site_active memblokir aplikasi?',
                        'a' => 'Setting <code>site_active</code> tersedia di Pengaturan Umum sebagai status aktif aplikasi dan disimpan sebagai boolean. Untuk menonaktifkan akses publik sementara, gunakan pengaturan ini bila logika tampilan/akses yang memakainya sudah diaktifkan di deployment Anda; jangan mengandalkan setting ini sebagai satu-satunya kontrol keamanan. Kontrol akses utama tetap autentikasi, 2FA, role/permission, dan middleware admin.',
                    ],
                    [
                        'q' => 'Kapan cache pengaturan perlu dibersihkan?',
                        'a' => 'Spatie Settings menyimpan cache; halaman Tautan Internal memanggil <code>SettingsCacheFactory::build()->clear()</code> setelah rotasi token. Jika perubahan setting melalui database atau command tidak langsung terlihat, jalankan <code>php artisan optimize:clear</code> atau bersihkan cache settings terkait. Jangan edit tabel settings langsung kecuali darurat dan setelah backup.',
                    ],
                ],
            ],
            [
                'id' => 'faq-notifikasi',
                'title' => 'Notifikasi, PWA & Tampilan',
                'description' => 'Notifikasi database, strip notifikasi, tema, PWA, dan pengalaman mobile.',
                'items' => [
                    [
                        'q' => 'Bagaimana notifikasi database ditampilkan?',
                        'a' => 'Komponen <code>Notifications\\NotificationStrip</code> dirender di bawah navbar pada layout aplikasi. Notifikasi belum dibaca tampil maksimal tiga item terbaru beserta waktu dan tautan internal yang aman; pengguna dapat menandai satu notifikasi atau semua sebagai dibaca. Pesan flash aksi (berhasil/gagal) juga tampil di area ini dan hilang otomatis setelah beberapa detik.',
                    ],
                    [
                        'q' => 'Notifikasi apa saja yang dibuat sistem?',
                        'a' => 'Notifikasi yang tersedia di kode: <code>LowCashBalanceNotification</code> untuk kas kecil dan BBM, <code>FacilityReportAssignedNotification</code> saat laporan fasilitas ditugaskan, <code>TaxReminderNotification</code> untuk pajak mendekati jatuh tempo, dan <code>TaxOverdueNotification</code> untuk pajak yang baru melewati jatuh tempo. Notifikasi dikirim ke pengguna terkait permission atau pemilik record, dengan dedulikasi untuk saldo menipis per 24 jam.',
                    ],
                    [
                        'q' => 'Bagaimana low balance notification mencegah spam?',
                        'a' => '<code>LowBalanceNotifier</code> mengecek notifikasi yang sudah ada pada pengguna dengan <code>data-&gt;type = low_cash_balance</code>, <code>data-&gt;dedupe_key</code>, dan <code>data-&gt;state</code> dalam 24 jam terakhir. Jika sudah pernah dikirim untuk state yang sama (menipis atau habis), pengguna tidak dikirimi lagi sampai 24 jam berikutnya atau state berubah. Pemeriksaan permission juga mencegah pengiriman jika permission <code>view_any_fuel</code> atau <code>view_any_petty_cash</code> belum ada di database.',
                    ],
                    [
                        'q' => 'Bagaimana tema terang/gelap bekerja?',
                        'a' => 'Tampilan memakai Tailwind dengan dukungan mode gelap dan preferensi tema pengguna. Nilai tema brand dari <code>GeneralSettings.site_theme</code> dipakai untuk warna dinamis aplikasi. Beberapa halaman seperti kalender agenda, monitoring form internal, dan scanner dirancang mengikuti tema agar kontras tetap terjaga. Jika warna tidak konsisten setelah ubah setting, bersihkan cache settings dan view.',
                    ],
                    [
                        'q' => 'Bagaimana PWA dan service worker caching bekerja?',
                        'a' => '<code>public/sw.js</code> melakukan precache halaman <code>offline.html</code> dan aset shell dengan nama cache <code>asseta-shell-v1</code>. Request navigasi halaman selalu mencoba jaringan lebih dulu dan fallback ke <code>offline.html</code> bila gagal, sehingga halaman dinamis tidak basi. Aset di path <code>/build/</code>, <code>/icons/</code>, <code>/images/</code>, <code>/css/</code>, dan <code>/js/</code> memakai cache-first dengan pembaruan caching di latar belakang. Jika aset build berubah nama file Vite, cache baru akan diambil otomatis.',
                    ],
                    [
                        'q' => 'Kenapa tombol pasang aplikasi tidak muncul di iPhone?',
                        'a' => 'iOS tidak mendukung <code>beforeinstallprompt</code> seperti Chrome Android. Untuk iPhone/iPad, aplikasi menampilkan panduan manual Tambahkan ke Layar Utama melalui Safari; browser pihak ketiga di iOS seperti Chrome/Firefox mendapat catatan tambahan karena opsi install PWA terbatas. Pengguna dapat membuka banner/panduan lewat tombol Pasang Aplikasi di menu profil kapan saja.',
                    ],
                    [
                        'q' => 'Bagaimana scanner kamera dan halaman scan bekerja?',
                        'a' => 'Scanner memakai library <code>html5-qrcode</code> yang membutuhkan HTTPS (atau localhost untuk pengembangan), izin kamera browser, dan kamera perangkat. Jika kamera tidak tersedia, pengguna masih bisa mengetik kode/nomor aset manual. Halaman <code>/asset/scan/{id}</code> mengarahkan ke alur scan/monitoring sesuai izin pengguna, dan navigasi bawah mobile menyediakan tombol tengah Scan Aset.',
                    ],
                ],
            ],
            [
                'id' => 'faq-ekspor',
                'title' => 'Ekspor, Cetak, PDF & Verifikasi',
                'description' => 'Jenis ekspor, cetak massal, label, profile PDF, dan verifikasi keaslian laporan.',
                'items' => [
                    [
                        'q' => 'Ekspor PDF apa saja yang tersedia?',
                        'a' => 'Route export di <code>routes/web.php</code> mencakup <code>export.asset</code>, <code>export.asset-requests</code>, <code>export.asset-purchase</code>, <code>export.asset-mutation</code>, <code>export.asset-monitoring</code>, <code>export.asset-maintenance</code>, <code>export.asset-disposal</code>, <code>export.asset-tax</code>, <code>export.atk-pickups</code>, <code>export.atk-stock</code>, <code>export.atk-stock-in</code>, <code>export.asset-profile</code>, <code>export.asset-profile-bulk</code>, dan <code>export.activity-log</code>. Laporan BBM dan kas kecil memiliki route laporan sendiri di prefix modul masing-masing. Ekspor memakai DomPDF dengan template di <code>resources/views/exports</code>.',
                    ],
                    [
                        'q' => 'Bagaimana ekspor massal label PNG ZIP bekerja dan berapa batasnya?',
                        'a' => '<code>AssetBarcodeController</code> memproses job label PNG dalam batch 12 aset per request AJAX, merender label PNG 300 DPI memakai GD/DNS2D, menyimpan file sementara, lalu menyusun ZIP. Job memiliki TTL 7200 detik dan dibersihkan otomatis saat job baru dimulai atau setelah download. Frontend menampilkan progress dan memanggil endpoint <code>process</code> berulang sampai selesai. Pastikan GD aktif dan storage dapat ditulis.',
                    ],
                    [
                        'q' => 'Bagaimana cetak profil aset massal bekerja?',
                        'a' => 'Cetak profil massal memakai job bertahap dengan batch 10 aset per request, merender fragmen HTML profil aset (bukan DomPDF), menyimpan <code>sheet-*.html</code> dan <code>style.css</code> di <code>storage/app/export-profile-jobs/{job}</code>, lalu download mengalirkan halaman siap cetak yang auto-fit satu aset per A4 dan memanggil dialog cetak browser. Foto diperkecil dengan <code>PdfImage</code> agar ringan. Ini sengaja dibuat ringan seperti cetak label, bukan render PDF server-side.',
                    ],
                    [
                        'q' => 'Bagaimana cetak profil aset satuan bekerja?',
                        'a' => 'Route <code>export.asset-profile</code> merender PDF DomPDF dengan mode auto-compact (compact-1/compact-2) agar konten maksimal satu halaman. Field atribut kategori dengan flag <code>show_in_pdf</code> ikut ditampilkan. Untuk data yang sangat panjang, gunakan cetak profil massal berbasis HTML bila membutuhkan hasil yang lebih ringan.',
                    ],
                    [
                        'q' => 'Bagaimana format label stiker aset?',
                        'a' => 'Halaman cetak label A4 memakai grid stiker 100 x 40 mm dengan susunan 2 kolom x 7 baris per halaman. Label memuat informasi aset dan QR/barcode yang dapat dipindai; halaman dapat disimpan sebagai PDF dari dialog cetak browser. Cetak label individual dan bulk tersedia dari halaman Data Aset dan menu terkait.',
                    ],
                    [
                        'q' => 'Bagaimana verifikasi keaslian laporan dengan QR bekerja?',
                        'a' => '<code>ReportVerification::make()</code> membuat record <code>ReportVerificationRecord</code> dengan kode 12 karakter dari alfabet tanpa karakter ambigu (tanpa I, O, 0, 1), diformat 4-4-4, serta URL pendek <code>/v/{code}</code> dan QR PNG. Halaman publik <code>/verifikasi-laporan</code> dan <code>/v/{code}</code> menampilkan metadata laporan, referensi, penerbit, dan waktu terbit dari database. Karena QR memakai URL pendek, QR lebih ringkas dan mudah dipindai.',
                    ],
                    [
                        'q' => 'Kenapa gambar atau QR tidak muncul di PDF?',
                        'a' => 'Periksa ekstensi PHP GD aktif, izin baca file foto/dokumen di storage, ukuran file yang terlalu besar, dan apakah disk yang diakses benar (local vs public). <code>PdfImage</code> mengecilkan foto ke JPEG untuk menjaga PDF ringan; gambar yang rusak atau formatnya tidak didukung dapat dilewati. DomPDF juga membutuhkan memory_limit cukup, disarankan minimal 512 MB untuk laporan besar.',
                    ],
                    [
                        'q' => 'Kenapa job cetak massal gagal atau kedaluwarsa?',
                        'a' => 'Job massal disimpan sementara dan dibersihkan otomatis setelah TTL 7200 detik; jika proses terlalu lama atau server restart, ulangi proses cetak. Pastikan <code>storage/app</code> dapat ditulis, permission benar, dan batas waktu eksekusi PHP cukup untuk memproses batch. Progress disimpan di <code>storage/app/export-progress/{key}.json</code> dan dibaca halaman loading.',
                    ],
                ],
            ],
            [
                'id' => 'faq-database-deploy',
                'title' => 'Database, Deployment & Pemeliharaan Server',
                'description' => 'Struktur database, migrasi, deployment, scheduler, testing, dan operasi server.',
                'items' => [
                    [
                        'q' => 'Apa prinsip utama skema database ASSETA?',
                        'a' => 'Entitas utama memakai UUID, master data tertentu memakai increment ID sesuai desain migrasi. Tabel penting memakai soft delete dan kolom pelacak pengguna (created_by, updated_by, deleted_by). Konfigurasi fleksibel disimpan sebagai JSON seperti metadata atribut kategori, boundary GeoJSON, dan <code>roles.menu_config</code>. Relasi memakai foreign key; observer memelihara data turunan, audit penghapusan, dan invalidasi cache master. Ringkasan domain tabel ada di Bagian 4 dokumen ini.',
                    ],
                    [
                        'q' => 'Bagaimana urutan deploy atau update aplikasi di server?',
                        'a' => 'Backup database dan file unggahan lebih dulu. Tarik kode dengan <code>git pull origin main</code>, jalankan <code>composer install --no-dev --optimize-autoloader</code> jika dependensi berubah, jalankan <code>npm install &amp;&amp; npm run build</code> jika aset frontend berubah (hasil public/build bisa diunggah tanpa Node di server), jalankan <code>php artisan migrate --force</code> jika ada migrasi baru, lalu <code>php artisan optimize:clear</code> dan <code>php artisan view:clear</code>. Pastikan permission storage dan bootstrap/cache benar serta cron scheduler aktif.',
                    ],
                    [
                        'q' => 'Kenapa git pull di server gagal dengan pesan divergent branches?',
                        'a' => 'Itu terjadi jika branch lokal server memiliki commit yang tidak ada di origin/main (misalnya pernah ada commit lain di server) sehingga Git menolak memilih strategi merge otomatis. Periksa dengan <code>git status -sb</code>, <code>git log --oneline origin/main..HEAD</code>, dan <code>git log --oneline HEAD..origin/main</code>. Jika commit lokal server tidak diperlukan, simpan backup file penting lalu <code>git reset --hard origin/main</code>; jika masih diperlukan, merge atau rebase manual agar tidak hilang. Modifikasi file tracked seperti <code>public/.htaccess</code> juga akan tertimpa reset.',
                    ],
                    [
                        'q' => 'Variabel lingkungan apa yang wajib benar di produksi?',
                        'a' => 'APP_ENV=production, APP_DEBUG=false, APP_KEY terisi, APP_URL domain HTTPS, DB_* sesuai database MySQL, SESSION_DRIVER=file, CACHE_DRIVER=file, QUEUE_CONNECTION=sync, SUPER_ADMIN_ROLE=super_admin, dan REGISTRATION_ENABLED=false jika pendaftaran publik tidak dibuka. <code>AppServiceProvider</code> melakukan fail-closed: di produksi tanpa APP_KEY atau dengan APP_DEBUG true aplikasi menolak boot dan URL dipaksa HTTPS. Jangan pernah menaruh nilai rahasia di repositori.',
                    ],
                    [
                        'q' => 'Scheduler apa saja yang harus berjalan di cron?',
                        'a' => 'Tambahkan cron setiap menit: <code>* * * * * cd /path/asseta &amp;&amp; php artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1</code>. <code>App\\Console\\Kernel</code> menjadwalkan <code>cash:check-low-balance</code> harian pukul 07:15 dan pembersihan <code>internal_form_events</code> lebih dari 30 hari harian pukul 03:10. Command <code>tax:send-reminders</code> dan <code>tax:update-penalties</code> tersedia manual dan sebaiknya dijadwalkan harian sesuai kebutuhan operasional karena tidak termasuk schedule bawaan Kernel.',
                    ],
                    [
                        'q' => 'Command artisan penting apa saja yang tersedia?',
                        'a' => 'Tersedia <code>php artisan migrate --seed</code>, <code>storage:link</code>, <code>optimize:clear</code>, <code>view:clear</code>, <code>schedule:run</code>, <code>cash:check-low-balance</code>, <code>tax:send-reminders</code>, <code>tax:update-penalties</code>, dan <code>db:copy-sqlite</code> untuk menyalin data SQLite ke MySQL. Generator bahasa <code>GenerateLang</code> juga tersedia untuk kebutuhan terjemahan. Jalankan command produksi dengan user web yang sama agar permission file baru konsisten.',
                    ],
                    [
                        'q' => 'Bagaimana kebijakan backup?',
                        'a' => 'Aplikasi tidak menyediakan tombol backup otomatis. Backup database dan file unggahan (storage/app) dilakukan berkala oleh pengelola server; lakukan backup sebelum update aplikasi, migrasi besar, atau perubahan data penting. Uji restore secara berkala agar backup terbukti dapat dipakai. Konfigurasikan retensi backup sesuai kebijakan instansi.',
                    ],
                    [
                        'q' => 'Bagaimana menjalankan test dan mengapa database test terpisah?',
                        'a' => 'Gunakan database pengujian terpisah <code>assets_test</code> yang dikonfigurasi di <code>phpunit.xml</code> (default port 3308 di file tersebut; sesuaikan dengan MySQL test Anda). Jangan arahkan <code>DB_DATABASE</code> test ke database produksi karena <code>RefreshDatabase</code> menghapus dan memigrasi ulang tabel. Jalankan <code>php artisan test</code> atau <code>php -d memory_limit=512M vendor/bin/phpunit</code>. Cakupan test mencakup autentikasi/2FA, password gate, aset, dokumen, laporan, agenda, BBM, kas kecil, ATK FIFO, Facility Care, admin panel, PWA, ekspor, dan security headers.',
                    ],
                    [
                        'q' => 'Apakah aplikasi membutuhkan queue worker?',
                        'a' => 'Konfigurasi default memakai <code>QUEUE_CONNECTION=sync</code> sehingga job dijalankan langsung dalam request dan tidak membutuhkan worker. Ekspor massal tidak memakai queue Laravel melainkan file sementara dan request AJAX batch dari halaman progress. Jika suatu saat mengubah QUEUE_CONNECTION ke database/redis, siapkan <code>php artisan queue:work</code> dan pastikan notifikasi/email tetap terkirim.',
                    ],
                    [
                        'q' => 'Ekstensi PHP dan batasan server apa yang perlu dipastikan?',
                        'a' => 'Pastikan PHP 8.2+ dengan ekstensi pdo_mysql, mbstring, openssl, fileinfo, tokenizer, xml, ctype, json, serta GD (dengan dukungan WebP dan FreeType untuk barcode/label) atau Imagick. Batas upload PHP <code>upload_max_filesize</code>/<code>post_max_size</code> harus cukup untuk dokumen aset 10 MB dan foto 5 MB. Untuk PDF dan laporan besar disarankan <code>memory_limit</code> minimal 512 MB. Pastikan <code>storage</code> dan <code>bootstrap/cache</code> writable oleh user web.',
                    ],
                ],
            ],
            [
                'id' => 'faq-troubleshooting',
                'title' => 'Troubleshooting & Error Umum',
                'description' => 'Gejala umum, penyebab, dan langkah perbaikan cepat.',
                'items' => [
                    [
                        'q' => 'Muncul 403 dengan pesan Konfirmasi password diperlukan untuk melanjutkan.',
                        'a' => 'Artinya request simpan edit atau hapus sampai ke server tanpa konfirmasi password yang segar. Pastikan modal konfirmasi tampil saat menekan Simpan/Hapus. Jika modal tidak muncul setelah pindah halaman, pastikan file <code>partials/password-gate.blade.php</code> terbaru sudah ter-deploy (ada cleanup <code>__assetaPasswordGateCleanup</code>), jalankan <code>php artisan view:clear</code>, lalu hard refresh browser (<code>Ctrl+Shift+R</code> atau kosongkan cache). Jika modal muncul tapi password benar tetap 403, periksa session storage dan waktu server.',
                    ],
                    [
                        'q' => 'Muncul 403 padahal menu terlihat dan tombol tersedia.',
                        'a' => 'Periksa permission pada role pengguna di Panel Admin > Role & Permission; tombol bisa saja berasal dari cache atau menu yang tampil karena permission lain. Aksi tertentu juga mensyaratkan kondisi data (misal hanya Super Admin untuk hapus, hanya pemilik/penanggung jawab untuk menyelesaikan laporan, atau status masih BON untuk edit transaksi). Jika user adalah Super Admin tetapi 403, pastikan role super_admin terpasang dan konfigurasi <code>app.super_admin_role</code> sesuai.',
                    ],
                    [
                        'q' => 'Muncul 419 Page Expired.',
                        'a' => 'Ini error CSRF/sesi kedaluwarsa. Muat ulang halaman lalu login kembali; pastikan <code>storage</code> session dapat ditulis, <code>SESSION_DRIVER</code> konsisten, dan jam server benar. Sesi juga bisa kedaluwarsa setelah <code>SESSION_LIFETIME</code> menit tanpa aktivitas. Setelah mengubah password sendiri, sesi memang diinvalidasi sehingga perlu login ulang di perangkat lain.',
                    ],
                    [
                        'q' => 'Muncul 500 Internal Server Error.',
                        'a' => 'Periksa <code>storage/logs/laravel.log</code>, Panel Admin > Exception, permission <code>storage</code> dan <code>bootstrap/cache</code>, ekstensi PHP (GD, mbstring, pdo_mysql), serta koneksi database. Di produksi pastikan <code>APP_DEBUG=false</code> agar detail error tidak bocor ke pengguna. Jika error terkait view/cache setelah deploy, jalankan <code>php artisan optimize:clear</code>.',
                    ],
                    [
                        'q' => 'Tampilan atau CSS tidak berubah setelah update.',
                        'a' => 'Jika mengubah template Blade, jalankan <code>php artisan view:clear</code>. Jika mengubah CSS/JS sumber, jalankan <code>npm run build</code> lalu unggah folder <code>public/build</code>, kemudian <code>php artisan optimize:clear</code>. Browser juga bisa menyimpan cache; lakukan hard refresh. Service worker tidak meng-cache HTML navigasi, tetapi aset build di-cache; nama file hash Vite berubah saat build baru.',
                    ],
                    [
                        'q' => 'Kenapa data di halaman kosong padahal ada di database?',
                        'a' => 'Cek filter aktif dan URL query string. Halaman Log Aktivitas di Panel Admin mewajibkan memilih tanggal dan menekan Tampilkan; Aktivitas Saya mewajibkan rentang tanggal. Daftar lain memakai filter <code>#[Url]</code> sehingga filter bisa terbawa saat berbagi tautan; gunakan tombol Reset Filter atau kosongkan filter. Untuk data yang dibatasi role, pengguna hanya melihat data yang diizinkan scope visibilitas (misal agenda ditugaskan, laporan fasilitas miliknya, atau permintaan yang terlihat oleh pembuat/approver).',
                    ],
                    [
                        'q' => 'Kenapa angka saldo BBM atau kas kecil tidak sesuai?',
                        'a' => 'Saldo BBM dihitung ulang dari seluruh deposit dan transaksi per jenis BBM; saldo kas kecil adalah total deposit dikurangi total pengeluaran. Jika ada transaksi yang diedit, dihapus, atau tanggalnya diubah, ledger dihitung ulang. Periksa transaksi pada rentang tanggal yang sama, apakah ada transaksi berstatus BON yang belum diverifikasi, atau data yang dihapus di arsip. Jangan mengubah tabel saldo langsung; koreksi lewat form agar validasi ledger berjalan.',
                    ],
                    [
                        'q' => 'Kenapa stok ATK tidak cocok dengan riwayat pergerakan?',
                        'a' => 'Stok barang dan lot FIFO seharusnya selalu sama karena <code>reconcile()</code> dipanggil saat setiap pergerakan. Jika ada data lama sebelum fitur lot aktif, reconcile membuat lot saldo awal bertanggal created_at barang atau mengurangi lot terbaru bila lot melebihi stok. Periksa riwayat stok masuk dan pengambilan, termasuk record yang dihapus Super Admin. Untuk menghitung ulang, lakukan koreksi lewat pergerakan stok masuk/keluar atau perbaiki di staging dengan persetujuan, bukan query SQL langsung di produksi.',
                    ],
                    [
                        'q' => 'Kamera scanner tidak mau terbuka.',
                        'a' => 'Kamera membutuhkan HTTPS di produksi (atau localhost saat development), izin kamera browser yang diizinkan, dan perangkat memiliki kamera. Di iPhone gunakan Safari atau Chrome terbaru; PWA yang dipasang dari layar utama juga didukung. Jika kamera tetap gagal, gunakan input manual nomor aset/barcode yang tersedia di halaman scanner dan kas BBM/ATK.',
                    ],
                    [
                        'q' => 'Notifikasi atau pengingat tidak muncul.',
                        'a' => 'Pastikan cron <code>php artisan schedule:run</code> berjalan setiap menit, lalu cek <code>storage/logs/laravel.log</code> untuk error. Command <code>cash:check-low-balance</code> berjalan pukul 07:15; pengingat pajak membutuhkan eksekusi <code>tax:send-reminders</code> dan <code>tax:update-penalties</code>. Notifikasi database mentah tersimpan di tabel <code>notifications</code>; jika notifikasi email tidak terkirim, periksa Pengaturan Mail dan uji email.',
                    ],
                    [
                        'q' => 'File foto atau dokumen aset 404 saat dibuka.',
                        'a' => 'Pastikan file ada di disk yang benar (<code>storage/app/private</code> atau <code>storage/app/public</code> sesuai model), permission file dapat dibaca user web, dan pengguna memiliki permission lihat aset terkait karena akses file melalui controller berizin. Jika <code>storage:link</code> belum dibuat, file public tidak dapat diakses lewat URL storage; tetapi foto/dokumen privat ASSETA memang dilayani controller, bukan storage link.',
                    ],
                    [
                        'q' => 'Modal konfirmasi password atau modal lain tidak muncul / halaman terkunci setelah navigasi.',
                        'a' => 'Gejala ini mengarah ke binding JavaScript lama terhadap DOM yang sudah diganti oleh <code>wire:navigate</code>. Pastikan build/partial terbaru ter-deploy, jalankan <code>php artisan view:clear</code>, lalu reload penuh. Untuk modal password gate, script sekarang membersihkan listener lama dan mengikat ulang ke elemen modal baru; jika Anda menambah script global baru di layout, gunakan pola delegation event di <code>document</code> atau daftar ulang setelah <code>livewire:navigated</code> agar tahan terhadap penggantian body.',
                    ],
                    [
                        'q' => 'Test PHPUnit gagal dengan Connection refused pada port 3308.',
                        'a' => '<code>phpunit.xml</code> menunjuk database MySQL test <code>assets_test</code> di port 3308. Jika MySQL lokal/CI Anda berjalan di port lain seperti 3306, buat database <code>assets_test</code> lalu jalankan test dengan override env, misal <code>DB_PORT=3306 php artisan test</code>, atau sesuaikan konfigurasi test Anda. Jangan pakai database kerja/produksi untuk test karena RefreshDatabase akan menghapus dan memigrasi ulang semua tabel.',
                    ],
                ],
            ],
        ];
    }
}
