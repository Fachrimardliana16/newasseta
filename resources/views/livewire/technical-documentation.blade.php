<div class="mx-auto max-w-6xl">
    @php
        $toc = [
            ['id' => 'ringkasan', 'label' => '1. Ringkasan Sistem'],
            ['id' => 'arsitektur', 'label' => '2. Arsitektur Aplikasi'],
            ['id' => 'struktur', 'label' => '3. Struktur Kode & Komponen'],
            ['id' => 'database', 'label' => '4. Basis Data & Model'],
            ['id' => 'keamanan', 'label' => '5. Autentikasi & Keamanan'],
            ['id' => 'alur-modul', 'label' => '6. Alur Modul Utama'],
            ['id' => 'navigasi-role', 'label' => '7. Navigasi & Role Menu'],
            ['id' => 'ekspor-cetak', 'label' => '8. Ekspor, Cetak & Job'],
            ['id' => 'deployment', 'label' => '9. Konfigurasi & Deployment'],
            ['id' => 'pengujian', 'label' => '10. Pengujian & Pemeliharaan'],
            ['id' => 'troubleshooting', 'label' => '11. Troubleshooting Teknis'],
            ['id' => 'referensi', 'label' => '12. Referensi Berkas & Perintah'],
            ['id' => 'faq', 'label' => '13. FAQ Lengkap'],
        ];
    @endphp

    <style>
        @media print {
            .technical-print-hide { display: none !important; }
            .technical-layout { display: block !important; }
            .technical-section { break-inside: avoid; box-shadow: none !important; }
        }
    </style>

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br bg-slate-900 p-6 text-white shadow-xl sm:p-8" style="background-image: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1e3a8a 100%);">
        <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-cyan-300/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-16 h-72 w-72 rounded-full bg-blue-400/15 blur-3xl"></div>

        <div class="relative">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-blue-100">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                Technical Documentation · Versi 1.6
            </span>

            <p class="mt-5 text-xs font-semibold uppercase tracking-[0.3em] text-blue-300">Internal Engineering Reference</p>
            <h1 class="mt-2 max-w-3xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">ASSETA</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100/90 sm:text-base">Technical Documentation Aplikasi Sistem Sumber Elektronik Tata Aset<br class="hidden sm:block"> Perumdam Tirta Perwira Kabupaten Purbalingga</p>

            <p class="mt-4 max-w-3xl text-sm leading-relaxed text-blue-100/75">Referensi teknis internal untuk Super Admin dan Tim IT: arsitektur aplikasi, struktur kode, basis data, autentikasi dan hak akses, alur modul, mekanisme ekspor bertahap, konfigurasi deployment, pengujian, pemeliharaan, troubleshooting teknis, serta FAQ lengkap ASSETA.</p>

            <div class="technical-print-hide mt-6 flex flex-wrap items-center gap-2">
                <a href="#ringkasan" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                    Mulai Membaca
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3"/></svg>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/15">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c1.9 1.112 4.18 1.671 6.53 1.671s4.63-.559 6.53-1.671M6.72 13.83A9.04 9.04 0 015.25 9.75c0-3.728 2.954-6.75 6.6-6.75s6.6 3.022 6.6 6.75c0 1.56-.52 3.001-1.397 4.16M6.72 13.829 6.75 21h10.5l.03-7.171M9 7.5h.008v.008H9V7.5zm6 0h.008v.008H15V7.5z"/></svg>
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </section>

    <div class="mt-4 grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Akses dokumen</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">Khusus Super Admin</p>
            <p class="mt-0.5 text-xs text-slate-500">Tersedia melalui menu profil pojok kanan atas.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cakupan teknis</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">Arsitektur · Database · Security · Deployment</p>
            <p class="mt-0.5 text-xs text-slate-500">Dokumen internal untuk pengelolaan aplikasi dan server.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Terakhir diperbarui</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">Desember 2026 · Versi 1.6</p>
            <p class="mt-0.5 text-xs text-slate-500">Selaras dengan rilis dan struktur kode terkini.</p>
        </div>
    </div>

    <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-3 text-xs leading-relaxed text-amber-900">
        <strong>Catatan kerahasiaan:</strong> dokumen ini memuat detail arsitektur, konfigurasi, dan prosedur operasional internal. Jangan bagikan tautan atau isinya kepada pengguna di luar Tim IT/Super Admin. Nilai rahasia seperti password, API key, APP_KEY, dan kredensial SMTP tidak ditulis di dokumen ini.
    </div>

    <div class="technical-layout mt-6 grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
        <aside class="technical-print-hide hidden lg:block">
            <nav class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 lg:sticky lg:top-24">
                <p class="px-2 pb-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Daftar Isi</p>
                <div class="space-y-0.5">
                    @foreach ($toc as $item)
                        <a href="#{{ $item['id'] }}" class="block rounded-lg px-2.5 py-2 text-[12px] font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-800">{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </nav>
        </aside>

        <div class="min-w-0 space-y-5">
            <details class="technical-print-hide rounded-2xl border border-slate-200 bg-white p-4 lg:hidden">
                <summary class="cursor-pointer text-sm font-semibold text-slate-800">Daftar Isi</summary>
                <div class="mt-2 grid gap-1 sm:grid-cols-2">
                    @foreach ($toc as $item)
                        <a href="#{{ $item['id'] }}" class="rounded-lg px-2 py-1.5 text-xs font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-800">{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </details>

            <section id="ringkasan" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 1</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Ringkasan Sistem</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <p>ASSETA adalah aplikasi web manajemen aset dan operasional Perumdam Tirta Perwira Kabupaten Purbalingga. Aplikasi mencakup siklus aset, agenda, kas BBM, kas kecil, Facility Care, ATK dengan stok FIFO, kepegawaian, master data, administrasi pengguna, laporan, dan layanan internal/publik.</p>

                    <div class="table-scroll">
                        <table class="w-full min-w-[32rem] text-left text-xs">
                            <tbody class="divide-y divide-slate-100">
                                <tr><td class="w-44 px-3 py-2 font-semibold text-slate-800">Backend</td><td class="px-3 py-2 text-slate-600">PHP ^8.2, Laravel Framework 12.x</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Frontend</td><td class="px-3 py-2 text-slate-600">Blade, Livewire 3, Alpine.js, Tailwind CSS 3, Vite 5</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Database</td><td class="px-3 py-2 text-slate-600">MySQL (utama); SQLite didukung untuk pengembangan</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">PDF & Barcode</td><td class="px-3 py-2 text-slate-600">barryvdh/laravel-dompdf, milon/barcode</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Peta & Scanner</td><td class="px-3 py-2 text-slate-600">Leaflet lokal, html5-qrcode (kamera perangkat)</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Library inti</td><td class="px-3 py-2 text-slate-600">Spatie Permission, Activitylog, Media Library, Settings; lorisleiva/laravel-actions</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">PWA</td><td class="px-3 py-2 text-slate-600">manifest.webmanifest, service worker, offline page</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Pengujian</td><td class="px-3 py-2 text-slate-600">PHPUnit 11, database test terpisah (assets_test)</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="text-xs font-semibold text-slate-800">Panel Aplikasi</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Panel utama untuk aset dan operasional sesuai role/permission.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="text-xs font-semibold text-slate-800">Panel Admin</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Khusus Super Admin: pengguna, role, pegawai, master organisasi, pengaturan, audit, exception.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <p class="text-xs font-semibold text-slate-800">Layanan Internal/Publik</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Form pengaduan &amp; ATK bertoken, verifikasi laporan, tautan publik agenda.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="arsitektur" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 2</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Arsitektur Aplikasi</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <p>ASSETA menggunakan arsitektur <strong>monolit modular</strong> berbasis Laravel MVC dengan Livewire sebagai lapisan interaksi utama. Tidak menggunakan Filament; seluruh tampilan aplikasi dikembangkan dengan Blade, Livewire, Alpine.js, dan Tailwind CSS.</p>

                    <div class="grid gap-2 text-xs sm:grid-cols-4">
                        <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-3"><p class="font-semibold text-slate-800">1. Presentation</p><p class="mt-1 text-slate-600">Blade layout, komponen Livewire, Alpine.js, Tailwind CSS, aset Vite.</p></div>
                        <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-3"><p class="font-semibold text-slate-800">2. Application</p><p class="mt-1 text-slate-600">Controller HTTP, komponen Livewire, Actions, Services, Support helpers.</p></div>
                        <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-3"><p class="font-semibold text-slate-800">3. Domain/Data</p><p class="mt-1 text-slate-600">Eloquent Model, relasi, observer, soft delete, casting, UUID.</p></div>
                        <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-3"><p class="font-semibold text-slate-800">4. Infrastructure</p><p class="mt-1 text-slate-600">MySQL, storage privat/publik, scheduler, cache file, PWA, PDF/QR, Leaflet.</p></div>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Pola request dan rendering</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Halaman GET diarahkan melalui <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">routes/web.php</span> ke komponen Livewire ber-layout <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">layouts.app</span> atau controller dokumen/ekspor.</li>
                            <li>Interaksi form, filter, modal, dan pagination berjalan melalui request Livewire ke endpoint update tanpa reload penuh; navigasi halaman menggunakan <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">wire:navigate</span>.</li>
                            <li>Validasi dan otorisasi dijalankan ulang pada method Livewire karena middleware route tidak otomatis berlaku pada request update.</li>
                            <li>Operasi bisnis yang kompleks dipisahkan ke Actions/Services agar dapat dipakai ulang dan diuji.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="struktur" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 3</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Struktur Kode &amp; Komponen</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div class="table-scroll">
                        <table class="w-full min-w-[34rem] text-left text-xs">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr><th class="rounded-l-lg px-3 py-2 font-semibold">Direktori</th><th class="rounded-r-lg px-3 py-2 font-semibold">Isi &amp; tanggung jawab</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">app/Livewire</td><td class="px-3 py-2">Komponen halaman dan form per domain: Admin, Agenda, Assets, Fuel, Internal, MasterData, Notifications, Operations, PettyCash, Records, dan komponen global.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">app/Http/Controllers</td><td class="px-3 py-2">Controller HTTP untuk foto/dokumen privat, halaman scan, invoice/dokumen cetak, laporan, verifikasi publik, ekspor PDF, dan konfirmasi password.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">app/Models</td><td class="px-3 py-2">46 model Eloquent untuk master data, aset, transaksi aset, ATK/FIFO, BBM, kas kecil, agenda, facility care, verifikasi laporan, pengguna.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">app/Actions</td><td class="px-3 py-2">Aksi bisnis: proses pembelian, simpan permintaan, mutasi aset, pemeliharaan, penghapusan, pergerakan stok ATK.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">app/Services</td><td class="px-3 py-2">Layanan domain: ledger BBM/kas kecil, low balance, denda pajak, impor kendaraan, dokumen aset, generator nomor aset.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">app/Support</td><td class="px-3 py-2">Helper lintas modul: NavigationMenu, PasswordConfirmation, ExportProgress, PdfMerger/PdfImage, ReportVerification, Wib, TextNormalizer, ImageUpload, GeoBoundary, TwoFactorAuth, dll.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">resources/views</td><td class="px-3 py-2">Layout aplikasi, komponen Blade, halaman Livewire, template export PDF, halaman cetak label/profil, print barcode, manual, technical documentation.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">database/migrations</td><td class="px-3 py-2">101 migrasi skema dan data referensi; seeder master data dan role/permission.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">tests</td><td class="px-3 py-2">58 berkas pengujian (Feature dan Unit) untuk alur utama, keamanan, laporan, ekspor, dan regresi.</td></tr>
                                <tr><td class="px-3 py-2 font-mono text-[11px] text-slate-800">public</td><td class="px-3 py-2">Hasil build Vite (<span class="font-mono text-[11px]">public/build</span>), PWA manifest/service worker/offline, aset vendor Leaflet, ikon, gambar.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs leading-relaxed text-slate-600">
                        <strong>Catatan skala repositori saat ini:</strong> 101 migrasi database, 46 model Eloquent, 20 file controller (termasuk base Controller), 94 komponen/kelas Livewire, 182 named route, dan 58 berkas test (56 Feature, 2 Unit). Angka dapat berubah seiring pengembangan.
                    </div>
                </div>
            </section>

            <section id="database" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 4</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Basis Data &amp; Model</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Prinsip utama</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Entitas utama menggunakan UUID; master data tertentu menggunakan incremental ID sesuai desain migrasi.</li>
                            <li>Soft delete dan kolom pelacak pengguna (created_by/updated_by/deleted_by) diterapkan pada tabel penting.</li>
                            <li>Konfigurasi fleksibel disimpan dalam kolom JSON, antara lain metadata atribut kategori aset, boundary polygon, dan <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">roles.menu_config</span>.</li>
                            <li>Activity log merekam perubahan data penting; exception record menyimpan error aplikasi untuk ditindaklanjuti.</li>
                            <li>Relasi utama memakai foreign key dan observer untuk pemeliharaan data turunan (misal status transaksi aset, agenda otomatis, audit penghapusan).</li>
                        </ul>
                    </div>

                    <div class="table-scroll">
                        <table class="w-full min-w-[34rem] text-left text-xs">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr><th class="rounded-l-lg px-3 py-2 font-semibold">Domain data</th><th class="rounded-r-lg px-3 py-2 font-semibold">Tabel/Model kunci</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Pengguna &amp; akses</td><td class="px-3 py-2">User, roles, permissions, model_has_roles/permissions, employees, master_departments, master_sub_departments, master_employee_position, master_cabang_unit.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Master aset</td><td class="px-3 py-2">MasterAssetsCategory, MasterAssetsCondition, MasterAssetsStatus, MasterAssetsLocation, MasterAssetsSubLocation, MasterAssetsTransactionStatus, MasterTaxType, AssetCategoryField.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Aset &amp; siklus</td><td class="px-3 py-2">Asset, AssetDocument, AssetRequests, AssetRequestItem, AssetPurchase, AssetMutation, AssetMonitoring, AssetMaintenance, AssetDisposal, AssetTax.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">ATK &amp; FIFO</td><td class="px-3 py-2">AtkItem, AtkStockLot, AtkStockMovement.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">BBM &amp; kas kecil</td><td class="px-3 py-2">FuelType, Fuel, FuelVehicleType, FuelVehicle, FuelBalance, FuelTransaction, FuelCompanySetting, FuelSignature, PettyCashCategory, PettyCashDeposit, PettyCashExpense.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Agenda &amp; fasilitas</td><td class="px-3 py-2">Agenda, ObWorkReport, InternalFormEvent, ReportVerificationRecord.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Sistem &amp; audit</td><td class="px-3 py-2">settings, activity_log, notifications, media, exception_records, failed_jobs, personal_access_tokens.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Catatan migrasi</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Migrasi bersifat maju (forward); deployment harus menjalankan <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">php artisan migrate --force</span> bila ada migrasi baru.</li>
                            <li>Beberapa migrasi berisi seed data referensi (permission, field kategori aset, dummy ATK, konfigurasi awal). Periksa sebelum dijalankan di data produksi.</li>
                            <li>Backup database wajib dilakukan sebelum migrasi besar atau pembaruan aplikasi.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="keamanan" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 5</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Autentikasi &amp; Keamanan</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Autentikasi</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Login berbasis username dan password; registrasi dapat diaktifkan/nonaktifkan melalui konfigurasi aplikasi.</li>
                            <li>Akun hasil registrasi harus diverifikasi Super Admin sebelum dapat digunakan; verifikasi email dan reset password tersedia.</li>
                            <li>2FA wajib untuk Super Admin dan dapat diaktifkan pengguna lain melalui menu profil; dilengkapi kode pemulihan terenkripsi.</li>
                            <li>Middleware autentikasi inti: <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">EnsureAppAuthenticated</span>, <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">EnsureTwoFactorVerified</span>, dan <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">EnsureAdminAccess</span> (khusus Super Admin).</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Otorisasi</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Role dan permission granular menggunakan Spatie Permission; aksi hapus hanya diizinkan untuk Super Admin melalui kebijakan <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">User::checkPermissionTo</span>.</li>
                            <li>Panel Admin dibatasi middleware <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">EnsureAdminAccess</span> dan komponen terkait memeriksa ulang izin.</li>
                            <li>Method Livewire memeriksa izin lagi pada setiap aksi karena middleware route tidak dijalankan ulang saat update.</li>
                            <li>NavigationMenu menyaring menu berdasarkan permission lalu menerapkan preferensi urutan/visibilitas per role.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Konfirmasi password aksi sensitif</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">PasswordConfirmation</span> menyimpan timestamp konfirmasi di session (TTL 120 detik).</li>
                            <li><span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">Livewire::listen('call', ...)</span> di <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">AppServiceProvider</span> menolak aksi hapus dan simpan perubahan data (edit) jika belum ada konfirmasi segar.</li>
                            <li>Frontend <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">partials/password-gate</span> menampilkan dialog password saat submit form edit/hapus, lalu POST ke <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">app.password.confirm</span> (<span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">PasswordConfirmationController</span>).</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Perlindungan data &amp; header</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Security headers di <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">SecurityHeaders</span>: CSP, X-Frame-Options, X-Content-Type-Options, HSTS, Referrer-Policy, Permissions-Policy, COOP/CORP, Cache-Control no-store untuk pengguna terautentikasi.</li>
                            <li>File privat (foto aset, dokumen aset/permintaan, bukti, foto ATK) disimpan di storage privat dan disajikan melalui controller yang memeriksa izin.</li>
                            <li>Produksi fail-closed di <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">AppServiceProvider</span>: APP_KEY wajib, APP_DEBUG harus false, URL dipaksa HTTPS.</li>
                            <li>Token formulir internal memiliki masa berlaku dan rotasi; akses/form event dicatat di <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">internal_form_events</span>.</li>
                            <li>Rate limit diterapkan pada login, registrasi, reset password, konfirmasi password, dan endpoint terkait.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="alur-modul" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 6</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Alur Modul Utama</h2>

                <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">Siklus aset</p>
                        <p class="mt-1 text-xs">Permintaan (multi-item) -> Approval -> Pembelian -> Pembentukan aset -> Mutasi/penempatan -> Monitoring -> Pemeliharaan -> Penghapusan/Pajak. Aksi kunci tersedia di <span class="font-mono text-[11px]">SaveAssetRequestAction</span>, <span class="font-mono text-[11px]">ProcessPurchaseAction</span>, <span class="font-mono text-[11px]">RecordAssetMutationAction</span>, <span class="font-mono text-[11px]">RecordAssetMaintenanceAction</span>, <span class="font-mono text-[11px]">RecordAssetDisposalAction</span>.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">ATK FIFO</p>
                        <p class="mt-1 text-xs">Barang masuk dibuat sebagai <span class="font-mono text-[11px]">AtkStockLot</span>; pengambilan memakai batch tertua lebih dulu melalui <span class="font-mono text-[11px]">RecordAtkStockMovementAction</span>. Riwayat pergerakan tersimpan di <span class="font-mono text-[11px]">AtkStockMovement</span> (type in/out, source app/internal_form, pengambil, foto bukti). Peringatan stok menipis/habis dan clear stock dihitung dari sisa lot.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">BBM &amp; kas kecil</p>
                        <p class="mt-1 text-xs">Transaksi lewat <span class="font-mono text-[11px]">FuelLedgerService</span> dan <span class="font-mono text-[11px]">PettyCashLedgerService</span>: saldo/deposit, transaksi BON, verifikasi SPJ (foto/dokumen), penguncian transaksi selesai, peringatan saldo menipis (<span class="font-mono text-[11px]">LowBalanceService</span> / <span class="font-mono text-[11px]">LowBalanceNotifier</span>), dan laporan.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">Agenda, Facility Care, notifikasi</p>
                        <p class="mt-1 text-xs">Agenda mendukung penugasan multi-pegawai, pengulangan (<span class="font-mono text-[11px]">AgendaRecurrence</span>), bukti penyelesaian, dan tautan publik. Catatan modul operasional masuk agenda otomatis melalui <span class="font-mono text-[11px]">AgendaAutoCreator</span> sesuai aturan. Facility Care memakai <span class="font-mono text-[11px]">ObWorkReport</span> dan <span class="font-mono text-[11px]">FacilityReportAssigner</span>. Notifikasi database tampil melalui <span class="font-mono text-[11px]">NotificationStrip</span> di bawah navbar.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">Verifikasi dokumen</p>
                        <p class="mt-1 text-xs"><span class="font-mono text-[11px]">ReportVerification::make()</span> membuat record verifikasi dan QR pendek; halaman publik <span class="font-mono text-[11px]">/verifikasi-laporan</span> atau <span class="font-mono text-[11px]">/v/{code}</span> menampilkan keaslian dokumen melalui <span class="font-mono text-[11px]">ReportVerificationController</span>.</p>
                    </div>
                </div>
            </section>

            <section id="navigasi-role" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 7</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Navigasi &amp; Role Menu</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <p>Definisi menu pusat berada di <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">App\Support\NavigationMenu</span>: <span class="font-mono text-[11px]">mainGroups()</span> untuk Panel Aplikasi dan <span class="font-mono text-[11px]">adminGroups()</span> untuk Panel Admin. Layout menyaring item berdasarkan permission pengguna, lalu menerapkan preferensi role.</p>
                    <ul class="list-disc space-y-1 pl-5">
                        <li>Preferensi role disimpan pada kolom JSON <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">roles.menu_config</span> dengan struktur <span class="font-mono text-[11px]">order</span> dan <span class="font-mono text-[11px]">hidden</span> untuk scope <span class="font-mono text-[11px]">app</span> dan <span class="font-mono text-[11px]">admin</span>.</li>
                        <li>Role tanpa konfigurasi mengikuti menu default terbaru; menu baru yang belum tercatat di urutan lama tampil di akhir.</li>
                        <li>Pengaturan dilakukan Super Admin melalui <strong>Panel Admin &gt; Role &amp; Permission</strong> pada bagian <strong>Menu Navigasi Role</strong>.</li>
                        <li>Manual Book dan Technical Documentation tidak lagi berada di sidebar Panel Admin. Keduanya dibuka dari menu profil pojok kanan atas; Technical Documentation hanya tampil untuk Super Admin.</li>
                        <li>Menu mobile memakai bottom navigation (tombol tengah langsung ke Scan Aset) dan bottom sheet daftar menu lengkap.</li>
                    </ul>
                </div>
            </section>

            <section id="ekspor-cetak" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 8</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Ekspor, Cetak &amp; Job Bertahap</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <p>Untuk data besar, ASSETA tidak memproses seluruh ekspor dalam satu request. Antrean ekspor berbasis file sementara dan diproses per batch oleh panggilan AJAX dari halaman progress.</p>

                    <div class="table-scroll">
                        <table class="w-full min-w-[34rem] text-left text-xs">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr><th class="rounded-l-lg px-3 py-2 font-semibold">Jenis ekspor</th><th class="rounded-r-lg px-3 py-2 font-semibold">Implementasi</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Label PNG ZIP</td><td class="px-3 py-2"><span class="font-mono text-[11px]">AssetBarcodeController</span>: job batch 12 aset, render label PNG 300 DPI per aset dengan GD/DNS2D, simpan file, susun ZIP, progress via <span class="font-mono text-[11px]">ExportProgress</span>, TTL 7200 detik, pruning otomatis.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Profil aset massal</td><td class="px-3 py-2"><span class="font-mono text-[11px]">ExportPdfController</span>: job batch 10 aset, render fragmen HTML profil (tanpa DomPDF), simpan <span class="font-mono text-[11px]">sheet-*.html</span> + <span class="font-mono text-[11px]">style.css</span>, lalu download mengalirkan halaman cetak siap-print dengan auto-fit satu aset per A4 dan dialog cetak browser. Foto memakai <span class="font-mono text-[11px]">PdfImage</span> dimensi/kompresi lebih kecil.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Laporan PDF</td><td class="px-3 py-2">Template Blade di <span class="font-mono text-[11px]">resources/views/exports</span>, dirender DomPDF; beberapa laporan memakai <span class="font-mono text-[11px]">PdfMerger</span> streaming bila terdiri dari banyak bagian.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Profile satuan</td><td class="px-3 py-2">Route <span class="font-mono text-[11px]">export.asset-profile</span> merender PDF DomPDF dengan auto-compact (compact-1/compact-2) hingga maksimal satu halaman.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Label PDF</td><td class="px-3 py-2">Halaman cetak stiker A4 dengan grid 100 x 40 mm (2 kolom x 7 baris), dapat disimpan sebagai PDF dari browser.</td></tr>
                                <tr><td class="px-3 py-2 font-semibold text-slate-800">Laporan inventaris Word</td><td class="px-3 py-2">Generator <span class="font-mono text-[11px]">AssetInventoryWordDocument</span> menghasilkan .docx per lokasi/sub lokasi.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Lokasi penyimpanan sementara</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">storage/app/export-jobs/{job}</span> untuk job label PNG ZIP.</li>
                            <li><span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">storage/app/export-profile-jobs/{job}</span> untuk job profil massal.</li>
                            <li><span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">storage/app/export-progress/{key}.json</span> untuk status progres yang dipoll halaman loading.</li>
                            <li>Job yang kedaluwarsa dibersihkan saat job baru dimulai dan setelah download selesai.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="deployment" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 9</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Konfigurasi &amp; Deployment</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Variabel lingkungan penting</h3>
                        <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-mono text-xs leading-relaxed text-slate-800">
                            APP_NAME=Asseta<br>
                            APP_ENV=production<br>
                            APP_DEBUG=false<br>
                            APP_KEY=...<br>
                            APP_URL=https://domain-aplikasi<br>
                            DB_CONNECTION=mysql<br>
                            DB_HOST=...<br>
                            DB_DATABASE=...<br>
                            SESSION_DRIVER=file<br>
                            CACHE_DRIVER=file<br>
                            QUEUE_CONNECTION=sync<br>
                            SUPER_ADMIN_ROLE=super_admin<br>
                            REGISTRATION_ENABLED=false
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Jangan menaruh nilai rahasia di dokumen ini atau di repositori. Gunakan .env server dan batasi akses file.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Langkah deploy/update</h3>
                        <ol class="mt-1 list-decimal space-y-1 pl-5">
                            <li>Pastikan backup database dan file unggahan sudah dibuat.</li>
                            <li>Tarik kode terbaru: <span class="font-mono text-[11px]">git pull origin main</span> atau dari bundle offline: <span class="font-mono text-[11px]">git pull ./asseta-main.bundle main</span>.</li>
                            <li>Jika ada dependensi baru: <span class="font-mono text-[11px]">composer install --no-dev --optimize-autoloader</span>.</li>
                            <li>Jika ada perubahan frontend: jalankan <span class="font-mono text-[11px]">npm install && npm run build</span> (hasil <span class="font-mono text-[11px]">public/build</span> dapat diunggah tanpa Node.js di server).</li>
                            <li>Jalankan migrasi bila ada: <span class="font-mono text-[11px]">php artisan migrate --force</span>.</li>
                            <li>Bersihkan cache: <span class="font-mono text-[11px]">php artisan optimize:clear</span> dan <span class="font-mono text-[11px]">php artisan view:clear</span>.</li>
                            <li>Pastikan permission storage/<span class="font-mono text-[11px]">bootstrap/cache</span> dan cron <span class="font-mono text-[11px]">schedule:run</span> aktif.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Scheduler &amp; perintah operasional</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Cron setiap menit: <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">php artisan schedule:run</span>.</li>
                            <li><span class="font-mono text-[11px]">cash:check-low-balance</span> dijadwalkan harian 07:15 untuk notifikasi saldo kas/BBM menipis.</li>
                            <li>Pembersihan <span class="font-mono text-[11px]">internal_form_events</span> lebih dari 30 hari dijadwalkan harian 03:10.</li>
                            <li>Command tersedia: <span class="font-mono text-[11px]">tax:send-reminders</span>, <span class="font-mono text-[11px]">tax:update-penalties</span>, <span class="font-mono text-[11px]">db:copy-sqlite</span>.</li>
                            <li>Pastikan ekstensi PHP GD aktif untuk pembuatan PNG label dan kompresi gambar.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="pengujian" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 10</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Pengujian &amp; Pemeliharaan</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <ul class="list-disc space-y-1 pl-5">
                        <li>Gunakan database pengujian terpisah (default <span class="font-mono text-[11px]">assets_test</span> di <span class="font-mono text-[11px]">phpunit.xml</span>), bukan database produksi.</li>
                        <li>Jalankan test PHPUnit dengan memori memadai untuk pengujian PDF/ekspor, misal: <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">php -d memory_limit=512M vendor/bin/phpunit</span> atau <span class="font-mono text-[11px]">php artisan test</span>.</li>
                        <li>Cakupan test: autentikasi/2FA, role access, password gate, aset &amp; boundary, dokumen, laporan, permintaan/pembelian, mutasi/monitoring/pemeliharaan/penghapusan/pajak, agenda, BBM, kas kecil, ATK FIFO, Facility Care, admin panel, role menu, manual book, PWA, notifikasi, ekspor, security headers.</li>
                        <li>Setiap perubahan fitur sebaiknya menambah/menyesuaikan test terkait dan menjalankan ulang test regresi.</li>
                        <li>Gunakan <span class="font-mono text-[11px]">composer analyse</span> (Larastan) dan <span class="font-mono text-[11px]">vendor/bin/pint --test</span> untuk pemeriksaan gaya kode bila diperlukan.</li>
                        <li>Pemeliharaan rutin: monitor <strong>Log Aktivitas</strong> dan <strong>Exception</strong> di Panel Admin, cek ukuran storage/log, job ekspor kedaluwarsa, dan status scheduler.</li>
                    </ul>
                </div>
            </section>

            <section id="troubleshooting" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 11</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Troubleshooting Teknis</h2>

                <div class="table-scroll mt-4">
                    <table class="w-full min-w-[34rem] text-left text-xs">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="w-[32%] rounded-l-lg px-3 py-2 font-semibold">Gejala</th><th class="rounded-r-lg px-3 py-2 font-semibold">Penyebab &amp; solusi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">403 saat akses halaman/aksi</td><td class="px-3 py-2">Akun tidak memiliki permission/role yang sesuai, atau aksi hapus/edit belum dikonfirmasi password. Periksa role &amp; permission di Panel Admin serta dialog konfirmasi password.</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">419 Page Expired</td><td class="px-3 py-2">Sesi/CSRF kedaluwarsa. Muat ulang halaman lalu login kembali; pastikan storage session dapat ditulis dan jam server benar.</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">500 Internal Server Error</td><td class="px-3 py-2">Periksa <span class="font-mono text-[11px]">storage/logs/laravel.log</span>, Panel Admin &gt; Exception, izin storage/bootstrap cache, serta ekstensi PHP (GD, mbstring, pdo_mysql).</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">Halaman edit 403 / terasa meminta password berulang</td><td class="px-3 py-2">Pastikan build CSS/JS terbaru dan cache view sudah dibersihkan. Password memang diminta saat submit simpan perubahan atau hapus, bukan saat membuka halaman edit.</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">Cetak massal gagal / job kedaluwarsa</td><td class="px-3 py-2">Job ekspor memiliki TTL 7200 detik dan dibersihkan otomatis. Ulangi proses cetak; pastikan storage/app dapat ditulis dan memory_limit PHP cukup (disarankan 512M untuk PDF).</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">Kamera scanner tidak terbuka</td><td class="px-3 py-2">Akses harus HTTPS, izin kamera browser aktif, dan perangkat memiliki kamera. Di iPhone gunakan Safari/Chrome terbaru; PWA dapat dipasang ke layar utama.</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">Tampilan/style tidak berubah setelah update</td><td class="px-3 py-2">Jalankan <span class="font-mono text-[11px]">npm run build</span> (jika mengubah CSS/JS), unggah public/build, lalu <span class="font-mono text-[11px]">php artisan view:clear</span> dan <span class="font-mono text-[11px]">php artisan optimize:clear</span>.</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">Notifikasi/scheduler tidak berjalan</td><td class="px-3 py-2">Pastikan cron <span class="font-mono text-[11px]">php artisan schedule:run</span> aktif tiap menit, queue sync sesuai .env, dan pengaturan mail benar bila memakai email.</td></tr>
                            <tr><td class="px-3 py-2 font-semibold text-slate-800">Gambar/QR tidak muncul di PDF</td><td class="px-3 py-2">Periksa ekstensi GD, izin file foto/dokumen, ukuran file, dan pastikan storage link/disk yang benar. PdfImage mengecilkan foto ke JPEG untuk menjaga PDF ringan.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="referensi" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 12</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Referensi Berkas &amp; Perintah</h2>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Berkas kunci</h3>
                        <ul class="mt-1.5 space-y-1 font-mono text-[11px] text-slate-600">
                            <li>routes/web.php</li>
                            <li>app/Support/NavigationMenu.php</li>
                            <li>app/Support/PasswordConfirmation.php</li>
                            <li>app/Support/ExportProgress.php</li>
                            <li>app/Support/PdfMerger.php &amp; PdfImage.php</li>
                            <li>app/Providers/AppServiceProvider.php</li>
                            <li>app/Http/Middleware/SecurityHeaders.php</li>
                            <li>app/Http/Controllers/ExportPdfController.php</li>
                            <li>app/Http/Controllers/AssetBarcodeController.php</li>
                            <li>resources/views/partials/password-gate.blade.php</li>
                            <li>resources/views/partials/bulk-print-script.blade.php</li>
                            <li>public/manifest.webmanifest &amp; public/sw.js</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Perintah penting</h3>
                        <ul class="mt-1.5 space-y-1 font-mono text-[11px] text-slate-600">
                            <li>php artisan migrate --seed</li>
                            <li>php artisan storage:link</li>
                            <li>php artisan schedule:run</li>
                            <li>php artisan optimize:clear</li>
                            <li>php artisan view:clear</li>
                            <li>npm run build</li>
                            <li>php -d memory_limit=512M vendor/bin/phpunit</li>
                            <li>composer analyse</li>
                            <li>php artisan tax:send-reminders</li>
                            <li>php artisan tax:update-penalties</li>
                            <li>php artisan cash:check-low-balance</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs leading-relaxed text-slate-600">
                    <strong>Dokumen terkait:</strong> Manual Book (panduan pengguna semua role, tersedia dari menu profil) dan laporan pengembangan aplikasi. Untuk perubahan arsitektur, skema database, atau alur keamanan, perbarui dokumen ini bersama kode dan pengujian agar tetap sinkron.
                </div>
            </section>

            <section id="faq" class="technical-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                @php $faqTotal = array_sum(array_map(fn ($group) => count($group['items']), $faqGroups)); @endphp
                <style>
                    .faq-answer code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 11px; background: #f1f5f9; border-radius: 4px; padding: 1px 5px; color: #0f172a; word-break: break-word; }
                    .faq-answer strong { color: #1e293b; font-weight: 600; }
                    .faq-answer em { font-style: italic; }
                    details.faq-item > summary::-webkit-details-marker { display: none; }
                    details.faq-item[open] > summary .faq-chevron { transform: rotate(180deg); }
                </style>

                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 13</p>
                <div class="mt-1 flex flex-wrap items-start justify-between gap-3">
                    <h2 class="text-xl font-semibold tracking-tight text-slate-900">FAQ Lengkap Sistem ASSETA</h2>
                    <div class="technical-print-hide flex items-center gap-2">
                        <button type="button" data-faq-toggle="open" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Buka Semua</button>
                        <button type="button" data-faq-toggle="close" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Tutup Semua</button>
                    </div>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    {{ $faqTotal }} pertanyaan dan jawaban teknis dalam {{ count($faqGroups) }} kelompok, mencakup seluruh modul, aturan bisnis, keamanan, ekspor, database, deployment, dan troubleshooting. Gunakan tombol <strong>Buka Semua</strong> untuk membaca sekaligus atau klik salah satu kelompok untuk melompat langsung. Saat dicetak, seluruh jawaban otomatis dibuka.
                </p>

                <div class="technical-print-hide mt-4 flex flex-wrap gap-1.5">
                    @foreach ($faqGroups as $group)
                        <a href="#{{ $group['id'] }}" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-[11px] font-medium text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800">{{ $group['title'] }}</a>
                    @endforeach
                </div>

                <div class="mt-6 space-y-7">
                    @foreach ($faqGroups as $group)
                        <div id="{{ $group['id'] }}" class="scroll-mt-24">
                            <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-slate-200 pb-2">
                                <h3 class="text-base font-semibold text-slate-900">{{ $group['title'] }}</h3>
                                <p class="text-[11px] text-slate-500">{{ count($group['items']) }} pertanyaan</p>
                            </div>
                            <p class="mt-1.5 text-xs text-slate-500">{{ $group['description'] }}</p>

                            <div class="mt-3 space-y-2">
                                @foreach ($group['items'] as $item)
                                    <details class="faq-item group rounded-xl border border-slate-200 bg-slate-50/70">
                                        <summary class="flex cursor-pointer list-none items-start justify-between gap-3 px-4 py-3 text-sm font-semibold leading-snug text-slate-800 transition hover:text-blue-800">
                                            <span>{{ $item['q'] }}</span>
                                            <svg class="faq-chevron mt-0.5 h-4 w-4 shrink-0 text-slate-400 transition-transform" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                                        </summary>
                                        <div class="faq-answer border-t border-slate-200/70 bg-white px-4 py-3 text-xs leading-relaxed text-slate-600 sm:text-[13px]">{!! $item['a'] !!}</div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <script>
                    (function () {
                        var section = document.getElementById('faq');
                        if (! section) {
                            return;
                        }

                        function setAllFaqOpen(open) {
                            section.querySelectorAll('details.faq-item').forEach(function (item) {
                                item.open = open;
                            });
                        }

                        section.querySelectorAll('[data-faq-toggle]').forEach(function (button) {
                            button.addEventListener('click', function () {
                                setAllFaqOpen(button.getAttribute('data-faq-toggle') === 'open');
                            });
                        });

                        window.addEventListener('beforeprint', function () {
                            setAllFaqOpen(true);
                        });
                    })();
                </script>
            </section>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center text-xs text-slate-500">
                Technical Documentation ASSETA · Versi 1.6 · Khusus Super Admin · Perumdam Tirta Perwira Kabupaten Purbalingga · Desember 2026
            </div>
        </div>
    </div>
</div>
