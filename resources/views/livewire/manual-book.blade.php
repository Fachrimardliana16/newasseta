<div class="mx-auto max-w-6xl">
    @php
        $toc = [
            ['id' => 'panduan-role', 'label' => 'Panduan Role'],
            ['id' => 'pendahuluan', 'label' => '1. Pendahuluan'],
            ['id' => 'kebutuhan-sistem', 'label' => '2. Kebutuhan Sistem'],
            ['id' => 'memulai', 'label' => '3. Memulai Aplikasi'],
            ['id' => 'manajemen-aset', 'label' => '4. Manajemen Aset'],
            ['id' => 'pemeliharaan-operasional', 'label' => '5. Pemeliharaan & Operasional'],
            ['id' => 'laporan', 'label' => '6. Laporan & Analitik'],
            ['id' => 'pengguna', 'label' => '7. Manajemen Pengguna'],
            ['id' => 'notifikasi', 'label' => '8. Notifikasi & Pengingat'],
            ['id' => 'keamanan', 'label' => '9. Backup & Keamanan Data'],
            ['id' => 'troubleshooting', 'label' => '10. Troubleshooting'],
            ['id' => 'glosarium', 'label' => '11. Glosarium'],
            ['id' => 'lampiran', 'label' => '12. Lampiran'],
        ];
    @endphp

    <style>
        @media print {
            .manual-print-hide { display: none !important; }
            .manual-layout { display: block !important; }
            .manual-section { break-inside: avoid; box-shadow: none !important; }
        }
    </style>

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 p-6 text-white shadow-xl shadow-blue-950/20 sm:p-8">
        <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-cyan-300/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-16 h-72 w-72 rounded-full bg-blue-400/15 blur-3xl"></div>

        <div class="relative">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-blue-100">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                Manual Book · Versi 1.5
            </span>

            <p class="mt-5 text-xs font-semibold uppercase tracking-[0.3em] text-blue-300">Manual Book</p>
            <h1 class="mt-2 max-w-3xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">ASSETA</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100/90 sm:text-base">Aplikasi Sistem Sumber Elektronik Tata Aset<br class="hidden sm:block"> Perumdam Tirta Perwira Kabupaten Purbalingga</p>

            <p class="mt-4 max-w-2xl text-sm leading-relaxed text-blue-100/75">Panduan lengkap penggunaan aplikasi dengan jalur terpisah untuk Super Admin, Admin, dan Pengguna Biasa: mulai dari masuk, mengelola aset dan peta, mencatat operasional, membuat laporan, sampai mengatur role, menu, pengguna, dan keamanan aplikasi.</p>

            <div class="manual-print-hide mt-6 flex flex-wrap items-center gap-2">
                <a href="#pendahuluan" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-blue-900 transition hover:bg-blue-50">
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
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Berlaku untuk</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">Super Admin · Admin · Pengguna Biasa</p>
            <p class="mt-0.5 text-xs text-slate-500">Panduan menyesuaikan role dan izin.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Akses manual</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">Menu profil pojok kanan atas</p>
            <p class="mt-0.5 text-xs text-slate-500">Tersedia untuk seluruh pengguna aplikasi.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Terakhir diperbarui</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">Desember 2026 · Versi 1.5</p>
            <p class="mt-0.5 text-xs text-slate-500">Termasuk peta aset, laporan ATK, menu per role, dan keamanan aksi.</p>
        </div>
    </div>

    <section class="manual-print-hide mt-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Panduan per role</p>
                <h2 class="mt-1 text-base font-semibold text-slate-900">Pilih jalur panduan sesuai role</h2>
                <p class="mt-0.5 text-xs leading-relaxed text-slate-500">Default mengikuti role akun yang sedang masuk. Pilih tab lain untuk melihat batas wewenang dan panduan role tersebut — berguna untuk Super Admin saat memberi pelatihan.</p>
            </div>
            <div class="grid w-full gap-2 sm:w-auto sm:grid-cols-3">
                @foreach ($audiences as $key => $meta)
                    <button
                        type="button"
                        wire:click="setAudience('{{ $key }}')"
                        class="flex min-w-0 flex-col items-start rounded-xl border px-3.5 py-2.5 text-left transition {{ $audience === $key ? 'border-blue-300 bg-blue-50 ring-2 ring-blue-500/20' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50' }}"
                    >
                        <span class="text-xs font-semibold {{ $audience === $key ? 'text-blue-900' : 'text-slate-800' }}">{{ $meta['label'] }}</span>
                        <span class="mt-0.5 text-[11px] leading-tight text-slate-500">{{ $meta['short'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
        <p class="mt-3 rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-600">
            Panduan aktif: <strong class="text-slate-900">{{ $audienceMeta['label'] }}</strong> — {{ $audienceMeta['short'] }}.
            Menu yang terlihat tetap mengikuti izin role dan pengaturan <strong>Menu Navigasi Role</strong>.
        </p>
    </section>

    <div class="manual-layout mt-6 grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
        <aside class="manual-print-hide hidden lg:block">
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
            <details class="manual-print-hide rounded-2xl border border-slate-200 bg-white p-4 lg:hidden">
                <summary class="cursor-pointer text-sm font-semibold text-slate-800">Daftar Isi</summary>
                <div class="mt-2 grid gap-1 sm:grid-cols-2">
                    @foreach ($toc as $item)
                        <a href="#{{ $item['id'] }}" class="rounded-lg px-2 py-1.5 text-xs font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-800">{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </details>

            {{-- PANDUAN ROLE --}}
            <section id="panduan-role" class="manual-section scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Panduan Role</p>
                        <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">{{ $audienceMeta['label'] }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $audienceMeta['short'] }}</p>
                    </div>
                    <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-800 ring-1 ring-inset ring-blue-200">{{ $audienceMeta['badge'] }}</span>
                </div>

                @if ($audience === 'super_admin')
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Wewenang utama</h3>
                            <ul class="mt-2 list-disc space-y-1.5 pl-5 text-xs leading-relaxed text-slate-600">
                                <li>Membuka seluruh menu aplikasi dan Panel Admin tanpa terkecuali.</li>
                                <li>Mengelola pengguna, verifikasi akun baru, pegawai, dan seluruh master data.</li>
                                <li>Mengubah <strong>Role &amp; Permission</strong>, termasuk mengatur visibilitas dan urutan <strong>Menu Navigasi Role</strong> per role.</li>
                                <li>Mengatur <strong>Pengaturan Umum</strong>, <strong>Tautan Internal</strong>, <strong>Pengaturan Mail</strong>, <strong>Log Aktivitas</strong>, dan <strong>Exception</strong>.</li>
                                <li>Satu-satunya role yang dapat menghapus data sesuai kebijakan aplikasi (tetap dengan konfirmasi password).</li>
                                <li>Mengakses <strong>Manual Book</strong> dan <strong>Technical Documentation</strong> melalui menu profil serta menjaga backup/keamanan server bersama Tim IT.</li>
                            </ul>
                        </div>
                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Batas &amp; kehati-hatian</h3>
                            <ul class="mt-2 list-disc space-y-1.5 pl-5 text-xs leading-relaxed text-slate-700">
                                <li>Role <strong>super_admin</strong> dilindungi dan tidak dapat diedit atau dihapus melalui form role.</li>
                                <li>Akun sendiri tidak dapat dihapus; penghapusan terakhir selalu melalui kebijakan server/backup.</li>
                                <li>Semua penyimpanan perubahan data dan penghapusan tetap meminta password akun, walaupun Anda Super Admin.</li>
                                <li>Jangan membagikan izin hapus atau perubahan role kepada role lain tanpa persetujuan pimpinan.</li>
                                <li>Perubahan menu role hanya memengaruhi tampilan; izin akses tetap ditentukan permission.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Rutinitas &amp; checklist Super Admin</h3>
                        <ol class="mt-2 list-decimal space-y-1.5 pl-5 text-xs leading-relaxed text-slate-600">
                            <li>Verifikasi akun pengguna baru di <strong>Panel Admin &gt; Pengguna</strong>, lalu tetapkan role yang tepat.</li>
                            <li>Tinjau <strong>Role &amp; Permission</strong> dan atur <strong>Menu Navigasi Role</strong> bila struktur organisasi atau menu berubah.</li>
                            <li>Periksa <strong>Exception</strong> dan <strong>Log Aktivitas</strong> secara berkala untuk mendeteksi error atau perubahan data sensitif.</li>
                            <li>Periksa <strong>Tautan Internal</strong> dan <strong>Pengaturan Mail</strong>; rotasi token bila tautan internal bocor.</li>
                            <li>Pastikan backup database dan file unggahan berjalan sebelum pembaruan aplikasi.</li>
                            <li>Saat menambah fitur atau menu baru: perbarui izin, menu default, RoleForm, dan dokumentasi ini.</li>
                        </ol>
                    </div>
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 text-xs leading-relaxed text-emerald-900">
                        <p class="font-semibold">Catatan pengembangan</p>
                        <p class="mt-1">Menu aplikasi dan panel admin didefinisikan di <span class="rounded bg-white/70 px-1.5 py-0.5 font-mono text-[11px]">App\Support\NavigationMenu</span>. Pengaturan role disimpan pada kolom <span class="rounded bg-white/70 px-1.5 py-0.5 font-mono text-[11px]">roles.menu_config</span>. Bila menu default berubah, role tanpa pengaturan khusus otomatis mengikuti menu terbaru; role dengan pengaturan khusus tetap memakai urutan tersimpan dan menu baru tampil di akhir.</p>
                    </div>
                @elseif ($audience === 'admin')
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Wewenang utama</h3>
                            <ul class="mt-2 list-disc space-y-1.5 pl-5 text-xs leading-relaxed text-slate-600">
                                <li>Mengelola seluruh siklus aset: data aset, permintaan, pembelian, mutasi, monitoring, pemeliharaan, penghapusan, dan pajak (sesuai izin).</li>
                                <li>Mengelola operasional: Agenda, Kas BBM, Kas Kecil, Facility Care, dan stok/pengambilan ATK.</li>
                                <li>Memverifikasi SPJ BBM dan SPJ Kas Kecil serta menyelesaikan pekerjaan Facility Care.</li>
                                <li>Mengelola master data yang tersedia di menu utama (kategori, kondisi, status, lokasi, sub lokasi, jenis pajak, master BBM) sesuai izin.</li>
                                <li>Melihat direktori pegawai (read-only) beserta riwayat aset, ATK, kas kecil, dan BBM.</li>
                                <li>Membuka laporan, analitik dashboard, dan ekspor PDF seluruh modul operasional.</li>
                            </ul>
                        </div>
                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Batas &amp; larangan</h3>
                            <ul class="mt-2 list-disc space-y-1.5 pl-5 text-xs leading-relaxed text-slate-700">
                                <li><strong>Tidak dapat membuka Panel Admin</strong> (pengguna, tambah/edit pegawai, role &amp; permission, pengaturan, log aktivitas, exception) — Panel Admin khusus Super Admin.</li>
                                <li>Tidak dapat membuat/mengubah role, permission, atau <strong>Menu Navigasi Role</strong>; perubahan tersebut hanya melalui Super Admin.</li>
                                <li>Tidak memiliki hak hapus data sesuai kebijakan aplikasi; tombol hapus tidak tersedia atau ditolak sistem.</li>
                                <li>Setiap penyimpanan perubahan data dan penghapusan yang tersedia tetap meminta password akun.</li>
                                <li>Menu yang tampil dapat disesuaikan Super Admin melalui pengaturan menu role; jumlah menu tidak menambah izin akses.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Rutinitas Admin</h3>
                        <ol class="mt-2 list-decimal space-y-1.5 pl-5 text-xs leading-relaxed text-slate-600">
                            <li>Periksa dashboard untuk agenda hari ini, stok ATK menipis, saldo kas/BBM, dan pengingat pajak.</li>
                            <li>Proses permintaan &amp; pembelian, catat mutasi/monitoring/pemeliharaan, dan lengkapi pajak aset.</li>
                            <li>Verifikasi SPJ BBM dan Kas Kecil secara berkala; selesaikan laporan Facility Care yang ditugaskan.</li>
                            <li>Lihat direktori pegawai dan riwayatnya bila perlu; mintakan penambahan pengguna, perubahan role, atau pembaruan data induk pegawai kepada Super Admin.</li>
                            <li>Buat laporan stok ATK, riwayat stok masuk, pengambilan ATK, dan laporan modul lain sesuai kebutuhan pimpinan.</li>
                            <li>Laporkan error 500 atau kebutuhan perubahan menu/pengaturan kepada Super Admin.</li>
                        </ol>
                    </div>
                @else
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Wewenang utama</h3>
                            <ul class="mt-2 list-disc space-y-1.5 pl-5 text-xs leading-relaxed text-slate-600">
                                <li>Membuka menu operasional sesuai izin: Agenda, Aset, ATK, Kas BBM, Kas Kecil, Facility Care, dan modul lain yang diberikan role Anda.</li>
                                <li>Mencatat permintaan barang, pengambilan ATK, pengeluaran/pengisian kas, transaksi BBM, laporan fasilitas, dan monitoring/pemeliharaan sesuai izin.</li>
                                <li>Melihat dashboard, notifikasi, manual book, profil, dan riwayat aktivitas pribadi.</li>
                                <li>Melihat direktori pegawai (read-only) beserta riwayat aset, ATK, kas kecil, dan BBM bila memiliki izin Pegawai.</li>
                                <li>Mengubah profil dan password sendiri melalui menu profil.</li>
                            </ul>
                        </div>
                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Batasan penting</h3>
                            <ul class="mt-2 list-disc space-y-1.5 pl-5 text-xs leading-relaxed text-slate-700">
                                <li>Tidak memiliki akses Panel Admin, pengaturan aplikasi, atau pengelolaan role.</li>
                                <li>Tidak dapat menghapus data; fokus pada mencatat, mengajukan, dan memperbarui data sesuai izin.</li>
                                <li>Agenda hanya menampilkan yang ditugaskan kepada Anda, kecuali memiliki izin manajer agenda.</li>
                                <li>Staff OB diarahkan ke Facility Care dan agenda yang ditugaskan.</li>
                                <li>Verifikasi SPJ BBM/Kas Kecil hanya untuk pengguna dengan izin verifikasi (manajemen/admin).</li>
                                <li>Setiap penyimpanan perubahan data dan penghapusan yang muncul tetap meminta password akun; minta admin bila menu tidak sesuai tugas.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Rutinitas Pengguna Biasa</h3>
                        <ol class="mt-2 list-decimal space-y-1.5 pl-5 text-xs leading-relaxed text-slate-600">
                            <li>Buka dashboard dan periksa notifikasi di bawah navbar serta badge agenda.</li>
                            <li>Selesaikan agenda yang ditugaskan, unggah catatan dan foto bukti, lalu tandai selesai.</li>
                            <li>Catat pengambilan ATK melalui tombol <strong>Scan Aset</strong> di navigasi bawah ponsel atau menu <strong>Stok &amp; Pengambilan</strong>.</li>
                            <li>Ajukan permintaan barang atau catat pengaduan/fasilitas sesuai izin; lengkapi foto dan data pendukung.</li>
                            <li>Gunakan fitur pencarian dan filter; jangan mengubah data yang bukan tanggung jawab Anda.</li>
                            <li>Ganti password secara berkala dan selalu keluar saat memakai perangkat bersama.</li>
                        </ol>
                    </div>
                @endif
            </section>

            {{-- 1. PENDAHULUAN --}}
            <section id="pendahuluan" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 1</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Pendahuluan</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">1.1 Tujuan Dokumen</h3>
                        <p class="mt-1">Manual Book ini menjadi panduan penggunaan aplikasi ASSETA bagi seluruh pengguna. Isinya menjelaskan cara masuk, mengelola data aset, mencatat kegiatan operasional, membuat laporan, serta mengatur pengguna dan hak akses.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">1.2 Ruang Lingkup</h3>
                        <p class="mt-1">Aplikasi mencakup pengelolaan aset dan kegiatan pendukungnya:</p>
                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-xs">
                                <p class="font-semibold text-slate-800">Aset</p>
                                <p class="mt-0.5 text-slate-500">Data aset, peta aset, permintaan barang, pembelian, mutasi, monitoring, pemeliharaan, penghapusan, dan pajak aset.</p>
                            </div>
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-xs">
                                <p class="font-semibold text-slate-800">Operasional</p>
                                <p class="mt-0.5 text-slate-500">Agenda &amp; kegiatan, kas BBM, kas kecil, Facility Care, pengelolaan ATK, dan direktori pegawai.</p>
                            </div>
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-xs">
                                <p class="font-semibold text-slate-800">Administrasi</p>
                                <p class="mt-0.5 text-slate-500">Pegawai, bagian dan jabatan, pengguna, role &amp; permission, menu per role, pengaturan aplikasi, serta log aktivitas.</p>
                            </div>
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-xs">
                                <p class="font-semibold text-slate-800">Pelaporan</p>
                                <p class="mt-0.5 text-slate-500">Laporan aset, stok &amp; pengambilan ATK, stok masuk, BBM, kas kecil, Facility Care, pemeliharaan, dan ekspor PDF.</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">1.3 Pengguna yang Dituju</h3>
                        <div class="table-scroll mt-2">
                            <table class="w-full min-w-[26rem] table-fixed text-left text-xs sm:min-w-[32rem]">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="w-[38%] rounded-l-lg px-3 py-2 font-semibold">Pengguna</th>
                                        <th class="rounded-r-lg px-3 py-2 font-semibold">Peran dalam aplikasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr class="{{ $audience === 'super_admin' ? 'bg-blue-50/60' : '' }}">
                                        <td class="px-3 py-2 font-medium text-slate-800">Super Admin</td>
                                        <td class="px-3 py-2 text-slate-600">Akses penuh: seluruh modul, Panel Admin, Role &amp; Permission, Menu Navigasi Role, Pengaturan Umum/Mail/Tautan Internal, Log Aktivitas, Exception, verifikasi akun, dan satu-satunya role dengan hak hapus data.</td>
                                    </tr>
                                    <tr class="{{ $audience === 'admin' ? 'bg-blue-50/60' : '' }}">
                                        <td class="px-3 py-2 font-medium text-slate-800">Admin</td>
                                        <td class="px-3 py-2 text-slate-600">Mengelola aset, operasional, master data di menu utama, verifikasi SPJ, direktori pegawai (read-only), dan laporan. Tidak dapat membuka Panel Admin, tidak dapat mengubah role/menu/pengaturan, dan tidak memiliki hak hapus data.</td>
                                    </tr>
                                    <tr class="{{ $audience === 'user' ? 'bg-blue-50/60' : '' }}">
                                        <td class="px-3 py-2 font-medium text-slate-800">Pengguna Biasa</td>
                                        <td class="px-3 py-2 text-slate-600">Staff, Staff Administrasi, Staff OB, dan role manajerial (Kasubag, Kabag, Direksi, Kanit, Kacab, Kasie) bekerja sesuai izin: mencatat, mengajukan, memverifikasi bila berizin, dan melihat data sesuai wewenang tanpa akses Panel Admin maupun hak hapus.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Menu yang muncul menyesuaikan role, permission, dan pengaturan <strong>Menu Navigasi Role</strong>. Panduan lengkap tiap kelompok tersedia pada bagian <a href="#panduan-role" class="font-semibold text-blue-700 underline">Panduan Role</a> di atas.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">1.4 Gambaran Sistem</h3>
                        <p class="mt-1">ASSETA berbasis web dan dapat dibuka dari komputer maupun ponsel. Semua data tersimpan terpusat sehingga perubahan dari satu unit langsung terlihat oleh pengguna yang berhak. Aplikasi dapat dipasang ke layar utama perangkat (PWA) agar lebih cepat diakses.</p>
                    </div>
                </div>
            </section>

            {{-- 2. KEBUTUHAN SISTEM --}}
            <section id="kebutuhan-sistem" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 2</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Kebutuhan Sistem</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">2.1 Perangkat</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Komputer Windows, laptop, atau ponsel Android/iOS.</li>
                            <li>RAM minimal 2 GB dan ruang penyimpanan yang cukup untuk browser.</li>
                            <li>Koneksi internet yang stabil saat membuka atau menyimpan data.</li>
                            <li>Kamera ponsel diperlukan untuk unggah foto langsung dan pemindaian QR/barcode.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">2.2 Browser</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Google Chrome, Microsoft Edge, atau Mozilla Firefox versi terbaru.</li>
                            <li>JavaScript dan cookies harus aktif.</li>
                            <li>Disarankan menggunakan dua versi terakhir agar tampilan dan unggah file berjalan normal.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">2.3 Akses &amp; Kredensial</h3>
                        <p class="mt-1">Akun dibuat oleh Admin Aplikasi. Setiap pengguna menerima username dan password awal, lalu disarankan mengganti password melalui menu profil.</p>
                        <div class="table-scroll mt-2">
                            <table class="w-full min-w-[28rem] table-fixed text-left text-xs sm:min-w-[34rem]">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="rounded-l-lg px-3 py-2 font-semibold">Kelompok role</th>
                                        <th class="rounded-r-lg px-3 py-2 font-semibold">Akses umum</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-800">Super Admin</td>
                                        <td class="px-3 py-2 text-slate-600">Seluruh modul, Panel Admin, pengelolaan role/menu/pengaturan, dan hak hapus data.</td>
                                    </tr>
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-800">Admin</td>
                                        <td class="px-3 py-2 text-slate-600">Modul aset &amp; operasional sesuai izin, verifikasi SPJ, direktori pegawai read-only. Tanpa Panel Admin, tanpa ubah role/menu/pengaturan, tanpa hapus data.</td>
                                    </tr>
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-800">Pengguna Biasa</td>
                                        <td class="px-3 py-2 text-slate-600">Modul operasional sesuai izin; role manajerial dapat memverifikasi SPJ/menyelesaikan fasilitas sesuai izin. Tanpa Panel Admin; Staff OB diarahkan ke Facility Care.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Role dan izin dapat berbeda tergantung pengaturan organisasi. Hubungi Admin Aplikasi bila menu yang dibutuhkan tidak muncul.</p>
                    </div>
                </div>
            </section>

            {{-- 3. MEMULAI --}}
            <section id="memulai" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 3</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Memulai Aplikasi</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">3.1 Proses Login</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka alamat aplikasi, lalu masuk ke halaman <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs">/app/login</span> bila belum diarahkan otomatis.</li>
                            <li>Isi <strong>Username</strong> dan <strong>Password</strong> yang diberikan Admin Aplikasi.</li>
                            <li>Centang <strong>Ingat saya</strong> bila memakai perangkat pribadi.</li>
                            <li>Klik tombol masuk. Setelah berhasil, Anda diarahkan ke Dashboard.</li>
                        </ol>
                        <div class="mt-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                            Percobaan login dibatasi 5 kali per menit. Bila berhasil masuk, hitungan otomatis direset. Lupa password? Gunakan tautan <strong>Lupa password</strong> pada halaman login atau hubungi Admin Aplikasi.
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Belum punya akun? Klik <strong>Daftar di sini</strong> pada halaman login, isi formulir registrasi, lalu tunggu verifikasi Super Admin. Akun belum dapat digunakan sebelum diverifikasi.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">3.2 Ringkasan Dashboard</h3>
                        <p class="mt-1">Dashboard menampilkan tab <strong>Aset</strong>, <strong>BBM</strong>, dan <strong>Kas Kecil</strong> sesuai izin Anda. Elemen umumnya:</p>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><strong>Ringkasan aset:</strong> total aset, aset aktif, dan aset yang perlu perhatian; tersedia tab Dashboard Aset, BBM, Kas Kecil, dan ATK sesuai izin.</li>
                            <li><strong>Agenda:</strong> agenda hari ini, 7 hari ke depan, agenda terlambat, dan jadwal realisasi RKA berikutnya.</li>
                            <li><strong>Pajak aset:</strong> jumlah pajak jatuh tempo dan total kewajiban yang belum dibayar.</li>
                            <li><strong>Mutasi terbaru, saldo BBM, kas kecil, dan stok ATK menipis</strong> sesuai modul yang dapat diakses.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">3.3 Navigasi, Tema, dan Profil</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Menu utama berada di sidebar kiri; pada ponsel gunakan tombol <strong>Menu</strong> di bagian bawah untuk membuka semua menu.</li>
                            <li>Navigasi bawah ponsel berisi pintasan <strong>Dashboard</strong>, <strong>Aset</strong>, tombol tengah <strong>Scan Aset</strong>, <strong>Stok ATK</strong>, dan <strong>Menu</strong>.</li>
                            <li>Tombol tengah <strong>Scan Aset</strong> langsung membuka halaman scanner monitoring untuk memindai QR/barcode aset. Halaman daftar <strong>Monitoring</strong> tetap tersedia di menu samping (<strong>Menu</strong>), tidak di navigasi bawah.</li>
                            <li>Gunakan tombol <strong>Ganti Tema</strong> untuk beralih mode terang/gelap; seluruh halaman termasuk Monitoring Form Internal mengikuti tema.</li>
                            <li>Menu profil di pojok kanan atas berisi <strong>Manual Book</strong>, <strong>Ubah Profil</strong>, panel admin (bila berhak), <strong>Technical Documentation</strong> (khusus Super Admin), dan <strong>Keluar</strong>.</li>
                            <li>Manual Book ini dapat dibuka dari menu profil dan memiliki <strong>Panduan per Role</strong> (Super Admin, Admin, Pengguna Biasa). <strong>Technical Documentation</strong> khusus Super Admin juga tersedia melalui menu profil.</li>
                            <li>Urutan dan visibilitas menu dapat diatur Super Admin per role melalui <strong>Panel Admin &gt; Role &amp; Permission</strong>; default-nya mengikuti menu yang berlaku saat ini.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- 4. MANAJEMEN ASET --}}
            <section id="manajemen-aset" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 4</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Manajemen Aset</h2>

                <div class="mt-4 space-y-5 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.1 Kategori Aset</h3>
                        <p class="mt-1">Kategori dikelola melalui menu <strong>Master &gt; Kategori</strong>. Contoh kategori yang umum dipakai:</p>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Aset infrastruktur (jaringan, instalasi, pipa, pompa).</li>
                            <li>Aset peralatan (tools, alat ukur, perangkat kerja).</li>
                            <li>Aset kendaraan (mobil, motor, kendaraan operasional).</li>
                            <li>Aset bangunan/fasilitas (gedung, ruang, fasilitas umum).</li>
                            <li>Aset lainnya sesuai kebutuhan organisasi.</li>
                        </ul>
                        <p class="mt-1 text-xs text-slate-500">Kategori menentukan jenis pajak yang tersedia saat menambah aset.</p>
                        <p class="mt-1"><strong>Atribut kategori:</strong> buka <strong>Master &gt; Atribut Kategori</strong> untuk menambah field khusus per kategori, misalnya luas tanah, nomor sertifikat, atau tanggal sertifikat. Field dapat ditandai wajib, ditampilkan di detail, dan disertakan di PDF profil aset.</p>
                        <p class="mt-1"><strong>Field bawaan:</strong> Tanah (luas, status/nomor/tanggal sertifikat, batas utara/selatan/timur/barat); Instalasi Pompa (kapasitas, head, daya, merek/model, nomor seri); IPA/IPAM (kapasitas produksi, volume reservoir, jumlah bak); Transmisi &amp; Distribusi (diameter, panjang, material, tahun pemasangan); Bangunan &amp; Gedung (luas, jumlah lantai, tahun bangun/renovasi, nomor PBG/IMB); Peralatan (merek/model, nomor seri, daya/tegangan, kalibrasi); Kendaraan (nomor rangka, nomor mesin, tahun, BPKB/STNK, pajak berikutnya, odometer); Inventaris Kantor (bahan, ukuran, warna).</p>
                        <p class="mt-1"><strong>Batas area:</strong> pada halaman Atribut Kategori, aktifkan <strong>Batas Area (Polygon)</strong> untuk kategori yang perlu digambar batasnya di peta, umumnya Tanah. Satu aset hanya menyimpan satu polygon. Kategori Tanah sudah aktif secara default.</p>
                        <p class="mt-1"><strong>Luas tanah:</strong> kategori Tanah otomatis memiliki field <strong>Luas Tanah</strong> (m²). Bila dikosongkan, nilainya diisi otomatis dari polygon saat aset disimpan; isi manual bila angka resmi berbeda. Nilai tampil di detail aset dan Cetak Profil.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.2 Menambah Aset Baru</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Aset &gt; Data Aset</strong>, lalu klik <strong>Tambah Aset</strong>.</li>
                            <li>Isi <strong>Nomor Aset</strong> sesuai format instansi. Nomor harus unik dan tidak boleh sama dengan aset lain.</li>
                            <li>Lengkapi nama aset, kategori, status, kondisi, tanggal pembelian, harga, sumber dana, merek, nilai buku, dan tanggal jatuh tempo nilai buku.</li>
                            <li>Tambahkan deskripsi bila diperlukan.</li>
                            <li>Unggah foto aset (JPG/PNG/WebP, maksimal 5 MB). Foto otomatis dikompres ke WebP.</li>
                            <li>Isi pajak yang muncul sesuai kategori, beserta nominal dan jatuh temponya.</li>
                            <li>Bila ingin langsung menempatkan aset, aktifkan <strong>Penempatan awal</strong> lalu pilih lokasi, sub lokasi, dan penanggung jawab. Koordinat peta bersifat opsional.</li>
                            <li>Jika kategori memiliki atribut tambahan, lengkapi field yang muncul pada bagian <strong>Data Tambahan</strong>.</li>
                            <li>Form aset terbagi menjadi tab <strong>Informasi Dasar</strong>, <strong>Peta &amp; Area</strong>, <strong>Nilai &amp; Pajak</strong>, dan <strong>Foto &amp; Dokumen</strong>.</li>
                            <li>Aktifkan toggle <strong>Lokasi Peta</strong>, lalu pilih <strong>Titik</strong> atau <strong>Polygon</strong> di sebelahnya. Mode Titik menaruh satu pin; mode Polygon menggambar batas area. Minimal 3 titik; gunakan tombol batalkan titik atau hapus semua bila perlu. Bila kategori memiliki field <strong>Luas Tanah</strong>, nilainya terisi otomatis dari polygon saat disimpan; nilai manual selalu dipakai bila diisi. Field luas berada di tab Informasi Dasar dan berupa input teks.</li>
                            <li>Dokumen pendukung seperti sertifikat dapat diunggah pada bagian <strong>Dokumen Pendukung</strong> di form tambah/edit maupun di halaman detail aset. Format PDF/JPG/PNG/WebP, maksimal 10 MB per file dan 10 file per penyimpanan. Dokumen bersifat privat dan hanya dapat dibuka pengguna berizin.</li>
                            <li>Klik <strong>Simpan</strong>.</li>
                        </ol>
                        <div class="mt-2 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs text-blue-800">
                            Penempatan awal akan tercatat sebagai mutasi pertama aset. Pastikan lokasi, sub lokasi, dan penanggung jawab sudah benar.
                        </div>
                        <p class="mt-2"><strong>Data akuntansi:</strong> isi <strong>Nomor Akun</strong>, <strong>Tanggal Transaksi</strong>, dan <strong>Bukti</strong> bila aset sudah tercatat di pembukuan. Ketiganya opsional dan tampil di daftar aset, detail aset, laporan inventaris, serta Cetak Profil.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.3 Melihat &amp; Mencari Aset</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Gunakan kolom pencarian untuk mencari nomor aset, nama, atau merek.</li>
                            <li>Filter berdasarkan kategori, kondisi, status, dan lokasi.</li>
                            <li>Klik baris aset untuk membuka detail: informasi aset, foto, data tambahan per kategori, batas area, dokumen pendukung, riwayat mutasi, pemeliharaan, dan pajak.</li>
                            <li>Gunakan <strong>Peta Aset</strong> untuk melihat sebaran aset bertitik maupun aset yang hanya memiliki batas area, atau <strong>Laporan Inventaris</strong> untuk rekap.</li>
                            <li>Di halaman <strong>Peta Aset</strong>, panel <strong>Daftar Aset di Peta</strong> memiliki tombol kecil ikon <strong>cari</strong> dan <strong>filter</strong> (kategori, status, kondisi, jenis lokasi). Secara default semua aset di peta ditampilkan; buka panel filter hanya saat diperlukan. Filter juga menyaring marker/area di peta.</li>
                            <li>Klik marker atau kartu daftar untuk membuka popup modern berisi foto, kategori, kondisi, status, penanggung jawab, alamat, luas area, koordinat, tombol <strong>Detail Aset</strong>, <strong>Edit Aset</strong> (password diminta saat menyimpan perubahan), <strong>Google Maps</strong>, <strong>Rute</strong>, dan <strong>Salin koordinat</strong>.</li>
                            <li>Jika ada peringatan jumlah aset belum bertitik/berarea, peringatan tampil di bagian atas halaman. Buka aset, edit, lalu tandai titik atau gambar batas area pada tab <strong>Peta &amp; Area</strong>.</li>
                            <li>Cetak QR/barcode aset dari halaman detail untuk mempermudah pemindaian.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.4 Mengubah Informasi Aset</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka detail aset, lalu klik <strong>Edit</strong>. Halaman atau modal edit langsung terbuka; sistem meminta <strong>konfirmasi password akun</strong> saat Anda menekan <strong>Simpan</strong>.</li>
                            <li>Perbarui data yang berubah. Nomor aset tetap harus unik.</li>
                            <li>Perbarui nomor akun, tanggal transaksi, atau bukti akuntansi bila terjadi perubahan pencatatan.</li>
                            <li>Tambahkan dokumen pendukung baru pada bagian <strong>Dokumen Pendukung</strong> bila diperlukan; hapus atau ganti judul dokumen melalui halaman detail aset.</li>
                            <li>Ganti foto bila perlu; foto lama akan dihapus setelah penyimpanan berhasil.</li>
                            <li>Klik <strong>Simpan</strong>. Perubahan data tercatat pada log aktivitas.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.5 Penonaktifan &amp; Penghapusan Aset</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Ubah status aset menjadi tidak aktif melalui master status atau modul terkait bila aset berhenti digunakan.</li>
                            <li>Untuk aset yang dihapus dari daftar, gunakan menu <strong>Aset &gt; Penghapusan</strong>, lalu catat tanggal, alasan, dan dokumen pendukung.</li>
                            <li>Penghapusan akan menandai aset tidak aktif dan menyimpan riwayat penghapusan.</li>
                            <li>Data yang dihapus dari aplikasi tidak langsung hilang permanen; admin masih dapat menelusuri log dan arsip sesuai kewenangan.</li>
                            <li>Kebijakan aplikasi: penghapusan data hanya dapat dilakukan <strong>Super Admin</strong>, selalu meminta konfirmasi password, dan tercatat pada log aktivitas. Admin/Pengguna Biasa dapat memperbarui status atau menonaktifkan data sesuai izin.</li>
                        </ul>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <h3 class="text-sm font-semibold text-slate-900">4.6 Permintaan Barang</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Aset &gt; Permintaan Barang</strong>, lalu buat permintaan baru.</li>
                            <li>Isi nomor dokumen, tanggal, daftar barang, jumlah, deskripsi, dan unggah dokumen pendukung.</li>
                            <li>Simpan, lalu ajukan untuk persetujuan melalui halaman persetujuan.</li>
                            <li>Setelah disetujui, permintaan dapat diproses menjadi pembelian.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.7 Pembelian Barang</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Aset &gt; Pembelian Barang</strong>.</li>
                            <li>Pilih permintaan yang akan diproses, lalu isi data pembelian dan unggah foto/invoice.</li>
                            <li>Simpan. Pembelian tertaut ke permintaan asal agar riwayat tidak terputus.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.8 Mutasi Aset</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Aset &gt; Mutasi</strong>, lalu tambah mutasi.</li>
                            <li>Pilih aset, lokasi/penanggung jawab asal dan tujuan, tanggal, serta keterangan.</li>
                            <li>Simpan. Mutasi memperbarui penempatan aset dan tercatat pada riwayat aset.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.9 Monitoring Aset</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Aset &gt; Monitoring</strong> untuk daftar monitoring, atau tekan tombol tengah <strong>Scan Aset</strong> di navigasi bawah ponsel / buka <strong>Aset &gt; Monitoring</strong> lalu pilih pemindaian QR/barcode.</li>
                            <li>Catat kondisi terbaru, tanggal pemeriksaan, petugas, dan unggah foto bila diperlukan.</li>
                            <li>Simpan. Riwayat monitoring tampil pada detail aset.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.10 Pemeliharaan Aset</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Aset &gt; Pemeliharaan</strong>, lalu tambah catatan pemeliharaan.</li>
                            <li>Pilih aset, tanggal, jenis pekerjaan, biaya, dan unggah invoice/dokumen bila ada.</li>
                            <li>Simpan. Riwayat pemeliharaan dapat dilihat per aset dan diekspor ke PDF.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">4.11 Pajak Aset</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Jenis pajak dikelola di <strong>Master &gt; Jenis Pajak</strong>, termasuk pengingat dalam hari.</li>
                            <li>Pajak dapat diisi saat menambah aset atau melalui menu <strong>Aset &gt; Pajak Aset</strong>.</li>
                            <li>Catat nominal pajak, denda, jatuh tempo, dan status pembayaran.</li>
                            <li>Pajak yang mendekati atau melewati jatuh tempo ditampilkan pada dashboard. Gunakan tombol ekspor PDF untuk arsip.</li>
                        </ol>
                    </div>
                </div>
            </section>

            {{-- 5. PEMELIHARAAN & OPERASIONAL --}}
            <section id="pemeliharaan-operasional" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 5</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Pemeliharaan &amp; Operasional</h2>

                <div class="mt-4 space-y-5 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.1 Pemeliharaan Preventif</h3>
                        <p class="mt-1">Jadwal pemeliharaan rutin dibuat melalui <strong>Agenda &amp; Kegiatan</strong> dengan fitur berulang (harian, mingguan, 2 mingguan, bulanan, tahunan, atau kustom). Isi pengingat dalam hari agar jadwal mudah dipantau pada badge agenda.</p>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buat agenda kategori <strong>Kegiatan</strong> atau <strong>Agenda</strong>.</li>
                            <li>Aktifkan <strong>Berulang</strong>, pilih frekuensi dan tanggal berakhir.</li>
                            <li>Tugaskan petugas pelaksana, lalu simpan. Agenda anak akan dibuat otomatis.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.2 Pemeliharaan Korektif</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Catat kerusakan melalui <strong>Pengaduan Fasilitas</strong> atau <strong>Monitoring Aset</strong>.</li>
                            <li>Unggah foto kerusakan dan isi lokasi serta deskripsi pekerjaan.</li>
                            <li>Tindak lanjuti melalui <strong>Laporan Facility Care</strong> atau catatan <strong>Pemeliharaan</strong>.</li>
                            <li>Perbarui status pekerjaan sampai selesai.</li>
                        </ol>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.3 Work Order &amp; Tindak Lanjut</h3>
                        <p class="mt-1">Work order operasional dicatat melalui <strong>Laporan Facility Care</strong> dan <strong>Pemeliharaan Aset</strong>. Setiap laporan memuat petugas, lokasi, pekerjaan, status, dan foto pendukung. Konfirmasi penyelesaian dilakukan dengan memperbarui status laporan menjadi selesai.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.4 Riwayat Pemeliharaan</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Buka <strong>Aset &gt; Pemeliharaan</strong> dan filter berdasarkan aset atau tanggal.</li>
                            <li>Riwayat per aset juga tampil pada halaman detail aset.</li>
                            <li>Gunakan ekspor PDF untuk kebutuhan arsip atau laporan.</li>
                        </ul>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-blue-50/60 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">5.5 Agenda &amp; Kegiatan</h3>
                        <p class="mt-1">Agenda menjadi pusat jadwal kegiatan, pajak, peringatan, dan realisasi anggaran (RKA). Tampilan utama berupa kalender bulanan.</p>
                        <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Utama &gt; Agenda &amp; Kegiatan</strong>.</li>
                            <li>Klik tanggal pada kalender untuk melihat agenda hari itu; daftar <strong>Agenda Bulan Ini</strong> tampil di bawah kalender.</li>
                            <li>Klik <strong>+ Tambah Agenda</strong> untuk membuat agenda baru. Bila dibuat dari tanggal kosong di kalender, tanggal otomatis terisi.</li>
                            <li>Isi judul, kategori, tanggal, waktu, lokasi, PIC, deskripsi, dan prioritas.</li>
                            <li>Tentukan <strong>petugas</strong> dari staf yang tersedia. Pencarian nama membantu memilih petugas. Hanya staf yang ditugaskan melihat agenda tersebut; manajer melihat semua agenda.</li>
                            <li>Atur <strong>Berulang</strong> bila agenda rutin, lalu simpan.</li>
                            <li>Saat pekerjaan selesai, klik <strong>Tandai Selesai</strong>, isi catatan penyelesaian minimal 10 karakter, dan unggah foto pendukung (maksimal 5 MB). Bukti tampil di detail agenda.</li>
                            <li><strong>Buka Kembali</strong> hanya tersedia untuk manajer dan akan menghapus bukti penyelesaian yang tersimpan.</li>
                            <li>Gunakan tombol <strong>Bagikan</strong> untuk membuat tautan publik agenda. Halaman publik hanya menampilkan informasi agenda, tanpa bukti penyelesaian atau daftar petugas. Tautan dapat dicabut kapan saja.</li>
                        </ol>
                        <p class="mt-2 text-xs text-slate-500">Gunakan tombol <strong>Filter</strong> untuk menyaring pencarian, kategori, status, dan petugas. Angka pada menu menunjukkan jumlah agenda hari ini yang menjadi tugas Anda.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.6 Kas BBM</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><strong>Saldo &amp; Deposit:</strong> catat saldo awal, deposit, dan mutasi saldo BBM. Surat permintaan BBM dapat diekspor ke PDF.</li>
                            <li>Setiap jenis BBM memiliki batas saldo (<strong>max deposit</strong>). Deposit berikutnya dibatasi sesuai sisa saldo jenis BBM tersebut, dan form menampilkan kapasitas maksimalnya.</li>
                            <li>Dashboard menampilkan peringatan bila saldo BBM sudah mendekati ambang menipis.</li>
                            <li><strong>Transaksi BBM:</strong> catat pengisian/pemakaian BBM, kendaraan, dan nominal. Transaksi baru tersimpan sebagai <strong>BON</strong> dan langsung mengurangi saldo BBM.</li>
                            <li><strong>Verifikasi SPJ BBM:</strong> buka halaman Transaksi BBM, pilih tab <strong>BON</strong> (atau klik kartu BON Belum SPJ), lalu klik <strong>Verifikasi</strong> pada baris transaksi. Unggah <strong>foto nota/struk</strong> dan <strong>form permintaan BBM yang sudah disetujui</strong>; setelah disimpan status berubah menjadi <strong>Selesai</strong> dan transaksi terkunci dari edit. Verifikasi hanya dapat dilakukan pengguna dengan izin verifikasi (admin/manajemen).</li>
                            <li>Transaksi dan deposit BBM tidak membuat agenda otomatis. Agenda BBM yang sudah ada tetap tersimpan.</li>
                            <li>PDF detail transaksi menampilkan foto struk BBM dan form permintaan dari dokumen SPJ. Form permintaan berformat PDF ditampilkan sebagai nama dokumen untuk dibuka melalui aplikasi.</li>
                            <li><strong>Kendaraan BBM:</strong> kelola data kendaraan operasional.</li>
                            <li><strong>Master BBM:</strong> atur jenis kendaraan, jenis BBM, produk BBM, dan pengaturan dokumen perusahaan.</li>
                            <li>Laporan tersedia dalam bentuk buku kas, rekap saldo, transaksi per kendaraan, dan PDF.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.7 Kas Kecil</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><strong>Pengisian Kas:</strong> catat deposit/pengisian kas kecil dan unggah bukti. Batas saldo kas kecil diatur di <strong>Panel Admin &gt; Pengaturan Umum</strong>; deposit berikutnya tidak boleh melebihi batas dikurangi saldo saat ini.</li>
                            <li><strong>Pengeluaran Kas:</strong> input pengeluaran baru tersimpan sebagai <strong>BON</strong>. BON langsung mengurangi saldo kas, tetapi belum dianggap selesai secara administrasi.</li>
                            <li><strong>Verifikasi SPJ:</strong> di halaman Kas Kecil &gt; Pengeluaran Kas, pilih tab <strong>BON</strong> (atau klik kartu BON Belum SPJ), lalu klik <strong>Verifikasi</strong> pada baris BON. Unggah foto nota/struk dan form permintaan yang sudah disetujui; setelah disimpan status berubah menjadi <strong>Selesai</strong>.</li>
                            <li>Verifikasi hanya dapat dilakukan pengguna dengan izin verifikasi (admin/manajemen). Pengeluaran yang sudah selesai terkunci dari edit biasa.</li>
                            <li>Dashboard membedakan saldo kas fisik, total BON belum SPJ, dan total yang sudah SPJ. Peringatan muncul bila saldo kas kecil mendekati ambang menipis.</li>
                            <li><strong>Kategori Kas Kecil:</strong> kelola kategori pengeluaran.</li>
                            <li>Arsip pengeluaran dan laporan buku kas tersedia, termasuk status BON/Selesai dan ekspor PDF.</li>
                            <li>Pengisian dan pengeluaran kas kecil tidak membuat agenda otomatis; agenda lama tetap tersimpan.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.8 Facility Care</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><strong>Laporan Facility Care:</strong> catat pekerjaan kebersihan/utilitas, petugas, lokasi, status, dan foto. Tentukan <strong>Ditugaskan kepada</strong> staf pelaksana. Kolom <strong>Petugas</strong> berupa pilihan staff untuk admin/super admin; staff lain otomatis memakai namanya dan kolom disembunyikan.</li>
                            <li><strong>Pengaduan Fasilitas:</strong> catat keluhan/kerusakan fasilitas, unggah foto, dan tugaskan penanggung jawab, lalu tindak lanjuti sampai selesai.</li>
                            <li>Staff hanya melihat laporan/pengaduan yang ia buat atau yang ditugaskan kepadanya. Pengguna dengan akses manajemen melihat seluruh data.</li>
                            <li>Tombol <strong>Selesaikan</strong> pada kolom aksi hanya tersedia bagi petugas yang ditugaskan, pembuat laporan, atau manajer.</li>
                            <li>Pengguna dengan role Staff OB langsung diarahkan ke halaman ini setelah login.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.9 Barang &amp; Stok ATK</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><strong>Daftar Barang ATK:</strong> kelola data barang, kategori, satuan, stok minimum, harga, dan barcode. Gunakan tombol QR atau pilih barang lalu <em>Cetak QR</em> untuk mencetak label QR yang bisa di-scan saat pengambilan.</li>
                            <li><strong>Stok &amp; Pengambilan:</strong> catat barang masuk, ambil ATK dengan scan kamera/QR atau pilih manual (pengambil, bagian otomatis dari pegawai, tanggal, keperluan, dan foto bukti), lalu lihat riwayatnya. Stok memakai <strong>FIFO</strong>: batch lama dipakai lebih dulu, dan saat restock masih ada stok lama akan muncul peringatan untuk menghabiskannya dulu.</li>
                            <li><strong>Laporan Stok ATK:</strong> klik tombol <strong>Laporan Stok</strong> di halaman Stok &amp; Pengambilan. Filter cari, kategori, dan status stok (Aman/Menipis/Habis), lihat ringkasan jenis barang, total unit, nilai persediaan, dan barang perlu perhatian, lalu klik <strong>Print</strong> untuk PDF ber-kop dan verifikasi.</li>
                            <li><strong>Laporan Riwayat Stok Masuk:</strong> klik tombol <strong>Report</strong> pada panel Riwayat Stok Masuk (atau <strong>Laporan Riwayat Stok Masuk</strong>). Filter tanggal dan cari barang/catatan; ringkasan menampilkan transaksi, total unit masuk, jenis barang, batch aktif, dan sisa batch FIFO. Tersedia ekspor PDF.</li>
                            <li><strong>Laporan Pengambilan:</strong> klik <strong>Laporan Pengambilan</strong> untuk analisa pengambilan per tanggal, barang, pengambil, keperluan, dan bukti foto; tersedia ekspor PDF.</li>
                            <li>Barang dengan stok di bawah minimum ditandai dan tampil pada ringkasan dashboard serta halaman Laporan Stok.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">5.10 Direktori Pegawai (Read-only)</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Menu <strong>Kepegawaian &gt; Pegawai</strong> di panel aplikasi hanya untuk melihat data pegawai; tidak ada tombol tambah, edit, atau hapus di halaman ini.</li>
                            <li>Buka detail pegawai untuk melihat riwayat: <strong>kepunyaan aset</strong>, <strong>pengambilan ATK</strong>, <strong>kas kecil</strong>, dan <strong>permintaan bahan bakar</strong>.</li>
                            <li>Pengelolaan data induk pegawai tetap dilakukan dari <strong>Panel Admin &gt; Pegawai</strong> oleh Super Admin.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- 6. LAPORAN --}}
            <section id="laporan" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 6</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Laporan &amp; Analitik</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">6.1 Laporan Aset</h3>
                        <p class="mt-1">Gunakan <strong>Data Aset &gt; Laporan Inventaris</strong> untuk rekap aset. Profil aset dapat diekspor ke PDF dari halaman detail atau dicetak massal melalui <strong>Cetak Profil</strong> yang membuka halaman cetak siap-print (satu aset per halaman A4; gunakan Cetak / Simpan PDF pada dialog browser). Label QR/barcode aset dapat dicetak melalui satu tombol <strong>Cetak Label</strong> dengan pilihan <strong>PDF</strong> atau <strong>ZIP PNG</strong> (gambar 100×40 mm siap cetak). Setiap modul aset (permintaan, pembelian, mutasi, monitoring, pemeliharaan, penghapusan, pajak) memiliki tombol ekspor PDF sendiri.</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">6.2 Laporan Pemeliharaan</h3>
                        <p class="mt-1">Buka <strong>Aset &gt; Pemeliharaan</strong>, terapkan filter yang diinginkan, lalu ekspor ke PDF.</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">6.3 Laporan BBM &amp; Kas Kecil</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>BBM: buku kas, rekap saldo, transaksi per kendaraan, dan surat permintaan BBM.</li>
                            <li>Kas kecil: buku kas, laporan deposit, laporan pengeluaran, dan detail pengeluaran.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">6.4 Ekspor PDF</h3>
                        <p class="mt-1">Tombol ekspor berada di halaman daftar/detail modul terkait. Pastikan filter sudah benar sebelum mengekspor agar laporan sesuai kebutuhan. Dokumen tertentu dilengkapi kode verifikasi yang dapat dicek pada halaman verifikasi publik.</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">6.5 Analitik Dashboard</h3>
                        <p class="mt-1">Dashboard merangkum kondisi aset, kewajiban pajak, mutasi terbaru, saldo BBM, kas kecil, dan stok ATK. Dashboard ATK berdiri sendiri dan mencakup analisa stok, arus 6 bulan, pengambil terbanyak, dan batch FIFO. Data diperbarui secara berkala; muat ulang halaman bila perlu data terbaru.</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">6.6 Laporan ATK</h3>
                        <p class="mt-1">Halaman <strong>Stok &amp; Pengambilan ATK</strong> menyediakan tiga laporan: <strong>Laporan Stok</strong> (posisi stok, nilai persediaan, status aman/menipis/habis), <strong>Laporan Riwayat Stok Masuk</strong> (periode, barang, catatan, sisa batch FIFO), dan <strong>Laporan Pengambilan</strong> (pengambil, bagian, keperluan, bukti foto). Ketiganya dapat difilter dan dicetak ke PDF dengan kop surat dan kode verifikasi.</p>
                    </div>
                </div>
            </section>

            {{-- 7. PENGGUNA (khusus Super Admin) --}}
            @if ($audience === 'super_admin')
            <section id="pengguna" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 7</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Manajemen Pengguna</h2>
                <p class="mt-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">Bagian ini khusus <strong>Super Admin</strong> melalui Panel Admin. Role Admin dan Pengguna Biasa tidak dapat membuka Panel Admin.</p>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">7.1 Registrasi &amp; Verifikasi Pengguna</h3>
                        <p class="mt-1">Pengguna dapat mendaftar sendiri melalui tautan <strong>Daftar di sini</strong> di halaman login. Akun tersimpan dalam status belum terverifikasi dan belum bisa digunakan. Super Admin membuka <strong>Panel Admin &gt; Pengguna</strong>, lalu menekan tombol <strong>Verifikasi</strong> pada akun tersebut. Setelah diverifikasi, akun otomatis mendapat role Staff dan dapat masuk. Role dapat disesuaikan kemudian melalui Ubah Pengguna.</p>
                        <p class="mt-1 text-xs text-slate-500">Formulir registrasi dilindungi pembatasan percobaan, honeypot, dan validasi password. Verifikasi hanya dapat dilakukan Super Admin; tautan email tidak mengaktifkan akun secara mandiri.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">7.2 Menambah Pengguna dari Panel Admin</h3>
                        <ol class="mt-1 list-decimal space-y-1.5 pl-5">
                            <li>Buka <strong>Panel Admin &gt; Pengguna</strong>, lalu klik tambah pengguna.</li>
                            <li>Isi username, email, nama depan dan belakang.</li>
                            <li>Tentukan role pengguna dan centang verifikasi bila akun langsung aktif.</li>
                            <li>Isi password dan konfirmasi, lalu simpan.</li>
                            <li>Bagikan username dan password awal secara aman; minta pengguna menggantinya melalui menu profil.</li>
                        </ol>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">7.3 Role, Permission &amp; Menu Navigasi Role</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Buka <strong>Panel Admin &gt; Role &amp; Permission</strong>.</li>
                            <li>Setiap role memiliki daftar izin yang menentukan aksi dan menu yang dapat dibuka.</li>
                            <li>Berikan izin seminimal mungkin sesuai tugas. Role super admin memiliki akses tertinggi dan tidak dapat diedit.</li>
                            <li>Pada form role tersedia bagian <strong>Menu Navigasi Role</strong> untuk <strong>Menu Aplikasi</strong> dan <strong>Menu Panel Admin</strong>. Centang untuk menampilkan menu, gunakan panah naik/turun untuk mengubah urutan, dan klik <strong>Reset ke default</strong> untuk kembali ke menu bawaan.</li>
                            <li>Default menu mengikuti menu yang berlaku saat ini. Role tanpa pengaturan khusus otomatis memakai default; menu baru yang ditambahkan di masa depan tampil otomatis di akhir urutan.</li>
                            <li>Pengaturan menu hanya memengaruhi tampilan; menu tetap hanya muncul bila role memiliki izin membuka halamannya.</li>
                            <li>Menyimpan perubahan role, permission, atau menu meminta password akun Anda.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">7.4 Menonaktifkan / Menghapus Pengguna</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Hapus pengguna dari <strong>Panel Admin &gt; Pengguna</strong>. Sistem menolak penghapusan bila pengguna masih terhubung dengan data penting.</li>
                            <li>Sebelum menghapus, pindahkan atau selesaikan data yang masih menjadi tanggung jawab pengguna.</li>
                            <li>Setiap penghapusan di sistem meminta konfirmasi password dan tercatat pada log aktivitas.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">7.5 Master Pegawai &amp; Organisasi</h3>
                        <p class="mt-1">Data pegawai, bagian, sub bagian, jabatan, serta cabang &amp; unit dikelola dari Panel Admin. Data ini dipakai saat menempatkan aset dan menugaskan pekerjaan.</p>
                    </div>
                </div>
            </section>

            @endif

            {{-- 8. NOTIFIKASI --}}
            <section id="notifikasi" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 8</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Notifikasi &amp; Pengingat</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">8.1 Pengingat Agenda</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Badge angka pada menu <strong>Agenda &amp; Kegiatan</strong> menunjukkan jumlah agenda hari ini yang menjadi tugas Anda.</li>
                            <li>Dashboard menampilkan agenda hari ini, 7 hari ke depan, agenda terlambat, dan jadwal realisasi RKA berikutnya.</li>
                            <li>Isi kolom <strong>Pengingat (hari)</strong> saat membuat agenda sebagai acuan persiapan.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">8.2 Pengingat Pajak, Stok ATK, dan Saldo Kas</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Pajak yang mendekati atau melewati jatuh tempo tampil pada dashboard.</li>
                            <li>Stok ATK di bawah batas minimum ditandai pada halaman ATK dan ringkasan dashboard.</li>
                            <li>Saldo Kas Kecil dan BBM yang berada di bawah ambang tampil sebagai peringatan pada dashboard masing-masing. Ambang diatur di <strong>Panel Admin &gt; Pengaturan Umum</strong>.</li>
                            <li>Command <code>cash:check-low-balance</code> dijadwalkan setiap pagi untuk mencatat notifikasi saldo menipis bagi pengguna dengan izin Kas Kecil/BBM. Scheduler server harus aktif agar berjalan otomatis.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">8.3 Notifikasi di Bawah Navbar</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Pesan setelah menyimpan atau menghapus data, serta peringatan hasil aksi, tampil di area tepat di bawah navbar. Pesan aksi otomatis hilang setelah beberapa detik.</li>
                            <li>Notifikasi database yang belum dibaca tampil maksimal tiga item terbaru di area yang sama, lengkap dengan waktu dan tautan aman (hanya tautan internal aplikasi).</li>
                            <li>Gunakan tombol <strong>Tandai dibaca</strong> pada satu notifikasi atau <strong>Tandai semua dibaca</strong> untuk membersihkan area.</li>
                            <li>Setelah pengeluaran kas kecil atau transaksi BBM membuat saldo mencapai ambang menipis, notifikasi saldo langsung muncul tanpa menunggu command harian. Banner peringatan juga tampil di halaman Saldo &amp; Deposit BBM, Transaksi BBM, Pengisian Kas Kecil, dan Pengeluaran Kas Kecil.</li>
                            <li>Pesan seperti <strong>“SPJ … berhasil diverifikasi.”</strong> tampil pada area ini setelah verifikasi SPJ.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">8.4 Pemasangan Aplikasi (PWA)</h3>
                        <p class="mt-1">Saat membuka aplikasi di browser yang mendukung, muncul ajakan <strong>Pasang Asseta</strong>. Di iPhone/iPad, buka lewat <strong>Safari</strong>, ketuk tombol <strong>Bagikan</strong>, pilih <strong>Tambahkan ke Layar Utama</strong>, lalu ketuk <strong>Tambah</strong>. Setelah dipasang, aplikasi dapat dibuka dari layar utama seperti aplikasi biasa. Halaman offline sederhana tersedia bila koneksi terputus.</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">8.5 Catatan</h3>
                        <p class="mt-1">Notifikasi utama berupa area di bawah navbar (pesan aksi dan notifikasi database), badge menu, ringkasan dashboard, peringatan saldo kas, dan email pengingat pajak bila penjadwalan email di server diaktifkan admin. Pastikan alamat email pengguna benar dan scheduler/queue server aktif.</p>
                    </div>
                </div>
            </section>

            {{-- 9. KEAMANAN --}}
            <section id="keamanan" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 9</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Backup &amp; Keamanan Data</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">9.1 Kebijakan Backup</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Backup database dan file unggahan dilakukan secara berkala oleh pengelola server.</li>
                            <li>Aplikasi tidak menyediakan tombol backup otomatis; koordinasikan jadwal backup dengan Admin Aplikasi/Tim IT.</li>
                            <li>Lakukan backup sebelum pembaruan aplikasi atau perubahan data besar.</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">9.2 Keamanan Akses</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Gunakan password yang kuat dan jangan berbagi akun.</li>
                            <li>Selalu klik <strong>Keluar</strong> setelah memakai perangkat bersama.</li>
                            <li>Login dibatasi untuk mencegah percobaan berulang.</li>
                            <li>Akses aplikasi sebaiknya melalui HTTPS.</li>
                            <li><strong>Konfirmasi password aksi sensitif:</strong> membuka halaman/modal edit tidak meminta password, tetapi setiap penyimpanan perubahan data dan penghapusan di panel aplikasi meminta password akun. Konfirmasi berlaku singkat di server.</li>
                            <li>Verifikasi dua faktor (2FA) dan kode pemulihan dapat diatur dari menu profil. Simpan kode pemulihan di tempat aman.</li>
                        </ul>
                    </div>
                    @if ($audience === 'super_admin')
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">9.3 Audit Log, Exception &amp; Pengawasan Internal</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li><strong>Panel Admin &gt; Log Aktivitas</strong> mencatat pembuatan, perubahan, dan penghapusan data penting.</li>
                            <li><strong>Panel Admin &gt; Exception</strong> menampilkan error aplikasi untuk ditindaklanjuti admin.</li>
                            <li><strong>Panel Admin &gt; Monitoring Form Internal</strong> memantau akses dan pengiriman formulir internal (Pengaduan Fasilitas &amp; Pengambilan ATK) secara langsung, mengikuti tema terang/gelap, dan dapat difilter 1/6/12/24 jam.</li>
                            <li>Gunakan log untuk menelusuri perubahan data bila terjadi selisih.</li>
                        </ul>
                    </div>
                    @endif
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">9.4 Tautan Publik Agenda</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Tautan publik memakai token acak panjang dan hanya dapat dibuat/dicabut manajer agenda.</li>
                            <li>Halaman publik tidak menampilkan bukti penyelesaian, daftar petugas, maupun tautan internal.</li>
                            <li>Cabut tautan segera bila tidak diperlukan. Tautan otomatis tidak berlaku setelah agenda dihapus.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- 10. TROUBLESHOOTING --}}
            <section id="troubleshooting" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 10</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Troubleshooting</h2>

                <div class="mt-4 space-y-3">
                    @php
                        $problems = [
                            ['title' => '10.1 Tidak Bisa Login', 'body' => 'Periksa username dan password (perhatikan huruf besar/kecil). Bila muncul pesan terlalu banyak percobaan, tunggu satu menit. Gunakan Lupa Password atau hubungi Admin Aplikasi bila akun belum aktif.'],
                            ['title' => '10.2 Data Tidak Ditemukan', 'body' => 'Kosongkan filter dan pencarian. Periksa apakah data berada pada tab/modul yang benar. Staf hanya melihat agenda yang ditugaskan; data tertentu juga dibatasi role. Bila data benar-benar hilang, cek Log Aktivitas bersama admin.'],
                            ['title' => '10.3 Gagal Mengunggah Foto/Dokumen', 'body' => 'Pastikan ukuran file maksimal 5 MB dan formatnya JPG, PNG, atau WebP. Foto dari iPhone (HEIC) perlu diubah ke JPG terlebih dahulu. Periksa juga koneksi internet.'],
                            ['title' => '10.4 Aplikasi Lambat atau Terputus', 'body' => 'Muat ulang halaman, periksa koneksi, dan coba browser lain. Bila memakai PWA, tutup lalu buka kembali aplikasi. Hindari membuka terlalu banyak tab aplikasi sekaligus.'],
                            ['title' => '10.5 Kode Error', 'body' => '403: akun tidak memiliki izin. 404: halaman/data tidak ditemukan atau tautan sudah tidak berlaku. 419: sesi kedaluwarsa, muat ulang lalu login kembali. 500: hubungi Admin Aplikasi dan sertakan waktu kejadian.'],
                            ['title' => '10.6 Tautan Agenda Tidak Bisa Dibuka', 'body' => 'Pastikan tautan disalin lengkap. Tautan menjadi tidak berlaku bila dicabut manajer atau agendanya dihapus. Minta manajer membuka kembali menu Bagikan untuk membuat tautan baru.'],
                            ['title' => '10.7 Diminta Password Saat Simpan Perubahan/Hapus', 'body' => 'Ini fitur keamanan. Membuka form edit tidak meminta password; password diminta saat Anda menekan Simpan atau tombol Hapus. Masukkan password akun Anda pada dialog Konfirmasi Password; password salah akan ditolak. Setelah benar, aksi dilanjutkan otomatis. Bila Anda tidak memiliki izin edit/hapus, hubungi Admin/Super Admin.'],
                            ['title' => '10.8 Aset Tidak Muncul di Peta Aset', 'body' => 'Buka aset, pilih Edit, lalu pada tab Peta & Area aktifkan Lokasi Peta dan pilih Titik atau tarik Polygon minimal 3 titik. Bila daftar di peta ter-filter, klik tombol ikon filter/cari untuk reset. Peringatan di atas halaman menampilkan jumlah aset yang belum bertitik/berarea.'],
                            ['title' => '10.9 Menu Tidak Sesuai Role', 'body' => 'Menu mengikuti izin role dan pengaturan Menu Navigasi Role. Super Admin dapat mengatur visibilitas/urutan menu pada form Role & Permission. Bila menu yang dibutuhkan tidak ada, periksa permission role Anda.'],
                            ['title' => '10.10 Scan Aset Tidak Membuka Kamera', 'body' => 'Pastikan membuka aplikasi melalui HTTPS, izin kamera browser aktif, dan perangkat memiliki kamera. Tombol tengah Scan Aset di navigasi bawah langsung menuju scanner monitoring; halaman daftar Monitoring tetap ada di menu samping.'],
                            ['title' => '10.11 Tampilan Terang/Gelap Tidak Konsisten', 'body' => 'Gunakan tombol Ganti Tema lalu muat ulang halaman bila perlu. Monitoring Form Internal dan grafiknya sudah mengikuti tema; laporkan bagian lain yang masih terang/gelap tidak sesuai ke Admin Aplikasi.'],
                        ];
                    @endphp

                    @foreach ($problems as $problem)
                        <details class="rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                            <summary class="cursor-pointer text-sm font-semibold text-slate-800">{{ $problem['title'] }}</summary>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $problem['body'] }}</p>
                        </details>
                    @endforeach
                </div>
            </section>

            {{-- 11. GLOSARIUM --}}
            <section id="glosarium" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 11</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Glosarium</h2>

                <div class="table-scroll mt-4">
                    <table class="w-full min-w-[28rem] table-fixed text-left text-xs sm:min-w-[34rem]">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="rounded-l-lg px-3 py-2 font-semibold">Istilah</th>
                                <th class="rounded-r-lg px-3 py-2 font-semibold">Arti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @php
                                $glossary = [
                                    ['Aset', 'Barang atau fasilitas yang dimiliki dan dikelola organisasi.'],
                                    ['Nomor Aset', 'Kode unik aset sesuai format instansi, dipakai sebagai identitas utama.'],
                                    ['Kategori', 'Pengelompokan aset, misalnya infrastruktur, peralatan, atau kendaraan.'],
                                    ['Kondisi', 'Keadaan aset, misalnya baik, rusak ringan, atau rusak berat.'],
                                    ['Status', 'Keadaan administratif aset, misalnya aktif atau tidak aktif.'],
                                    ['Mutasi', 'Perpindahan aset antar lokasi atau penanggung jawab.'],
                                    ['Monitoring', 'Pemeriksaan kondisi aset secara berkala.'],
                                    ['Pemeliharaan', 'Perawatan atau perbaikan aset beserta biaya dan riwayatnya.'],
                                    ['Penghapusan', 'Proses mengeluarkan aset dari daftar aktif karena tidak digunakan lagi.'],
                                    ['RKA', 'Rencana Kerja dan Anggaran; jadwal realisasinya dicatat pada agenda.'],
                                    ['Agenda', 'Jadwal kegiatan, peringatan, pajak, atau realisasi anggaran.'],
                                    ['PIC', 'Person in Charge, penanggung jawab kegiatan atau aset.'],
                                    ['BBM', 'Bahan Bakar Minyak; mencakup saldo, deposit, transaksi, dan kendaraan.'],
                                    ['Kas Kecil', 'Dana operasional kecil untuk pengeluaran rutin.'],
                                    ['ATK', 'Alat Tulis Kantor.'],
                                    ['Facility Care', 'Pengelolaan kebersihan, kenyamanan, dan perbaikan fasilitas.'],
                                    ['Role', 'Peran pengguna yang menentukan sekelompok hak akses.'],
                                    ['Permission', 'Izin spesifik untuk membuka menu atau melakukan aksi.'],
                                    ['Menu Navigasi Role', 'Pengaturan urutan dan visibilitas menu per role; default mengikuti menu berlaku saat ini.'],
                                    ['Peta Aset', 'Halaman sebaran aset berdasarkan titik koordinat atau batas area (polygon) dengan filter, pencarian, dan tautan Google Maps.'],
                                    ['FIFO', 'First In First Out; stok ATK yang lebih dulu masuk dipakai lebih dulu.'],
                                    ['Konfirmasi Password', 'Dialog keamanan yang meminta password akun saat menyimpan perubahan data atau menghapus data.'],
                                    ['Soft Delete', 'Penghapusan data yang ditandai terhapus namun masih tersimpan untuk audit/arsip.'],
                                ];
                            @endphp
                            @foreach ($glossary as [$term, $meaning])
                                <tr>
                                    <td class="px-3 py-2 font-medium text-slate-800">{{ $term }}</td>
                                    <td class="px-3 py-2 text-slate-600">{{ $meaning }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 12. LAMPIRAN --}}
            <section id="lampiran" class="manual-section scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Bagian 12</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Lampiran</h2>

                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Template Nomor Aset</h3>
                        <p class="mt-1">Gunakan format yang konsisten dan unik. Contoh:</p>
                        <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm text-slate-800">AST-[TAHUN]-[URUTAN] &nbsp;→&nbsp; AST-2026-0001</div>
                        <p class="mt-1 text-xs text-slate-500">Sesuaikan dengan SOP instansi. Nomor aset tidak boleh sama antar aset.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Checklist Menambah Aset</h3>
                        <ul class="mt-1 space-y-1.5">
                            @foreach ([
                                'Nomor aset sudah unik dan sesuai format.',
                                'Kategori, status, dan kondisi sudah benar.',
                                'Tanggal pembelian, harga, sumber dana, dan nilai buku terisi.',
                                'Foto aset sudah diunggah (bila ada).',
                                'Pajak sudah diisi sesuai kategori.',
                                'Lokasi, sub lokasi, dan penanggung jawab sudah benar.',
                            ] as $check)
                                <li class="flex items-start gap-2 text-xs">
                                    <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded border border-emerald-300 bg-emerald-50 text-xs font-bold text-emerald-700">✓</span>
                                    <span>{{ $check }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Alur Permintaan sampai Penempatan</h3>
                        <div class="mt-2 grid gap-2 text-xs sm:grid-cols-4">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3"><p class="font-semibold text-slate-800">1. Permintaan</p><p class="mt-0.5 text-slate-500">Catat kebutuhan dan dokumen.</p></div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3"><p class="font-semibold text-slate-800">2. Persetujuan</p><p class="mt-0.5 text-slate-500">Pimpinan menyetujui permintaan.</p></div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3"><p class="font-semibold text-slate-800">3. Pembelian</p><p class="mt-0.5 text-slate-500">Proses pembelian dan invoice.</p></div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3"><p class="font-semibold text-slate-800">4. Penempatan</p><p class="mt-0.5 text-slate-500">Catat aset dan mutasi awal.</p></div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Bantuan</h3>
                        <p class="mt-1">Bila mengalami kendala yang tidak terselesaikan melalui panduan ini, hubungi <strong>Admin Aplikasi / Tim IT Perumdam Tirta Perwira Kabupaten Purbalingga</strong> dan sertakan tangkapan layar serta waktu kejadian.</p>
                    </div>
                </div>
            </section>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center text-xs text-slate-500">
                Manual Book ASSETA · Versi 1.5 · Perumdam Tirta Perwira Kabupaten Purbalingga · Desember 2026
            </div>
        </div>
    </div>
</div>
