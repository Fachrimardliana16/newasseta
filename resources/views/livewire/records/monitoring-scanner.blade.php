<div class="mx-auto w-full min-w-0 max-w-5xl space-y-6">
    <div class="flex min-w-0 flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('app.monitorings.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Monitoring
            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Scan &amp; Monitoring Aset</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Scan QR atau masukkan nomor aset.</p>
        </div>
        @if ($showAssetInfo)
            <button type="button" wire:click="resetScan" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6M5.5 16.5A8.5 8.5 0 0019 12M18.5 7.5A8.5 8.5 0 005 12"/></svg>
                Scan Aset Lain
            </button>
        @endif
    </div>

    @if ($scanMessage !== '')
        <div class="min-w-0 break-words rounded-xl border px-4 py-3 text-sm {{ $scanMessageType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
            {{ $scanMessage }}
        </div>
    @endif

    <section class="w-full min-w-0 max-w-full overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" x-data="monitoringScanner()" x-init="init()">
        <div class="flex min-w-0 items-start gap-3 border-b border-slate-100 pb-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100">
                <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h4.5v4.5h-4.5zM15.75 4.5h4.5v4.5h-4.5zM3.75 15h4.5v4.5h-4.5zM15.75 15h4.5v4.5h-4.5zM12 4.5v15M4.5 12h15"/></svg>
            </span>
            <div class="min-w-0">
                <h2 class="text-sm font-semibold text-slate-900">QR Code / Barcode</h2>
                <p class="text-xs text-slate-500">Gunakan kamera belakang atau ketik nomor aset.</p>
            </div>
        </div>

        <div class="mt-5 grid min-w-0 gap-5 lg:grid-cols-2">
            <div class="min-w-0">
                <div class="relative flex min-h-[280px] w-full max-w-full items-center justify-center overflow-hidden rounded-2xl bg-slate-900">
                    <div id="qr-reader-monitoring" class="w-full" x-show="cameraActive" x-cloak></div>
                    <div x-show="! cameraActive" x-cloak class="flex flex-col items-center px-6 py-12 text-center text-slate-500">
                        <svg aria-hidden="true" focusable="false" class="h-14 w-14 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3.75h-3v3M17.25 3.75h3v3M6.75 20.25h-3v-3M17.25 20.25h3v-3M7.5 12h9M12 7.5v9"/></svg>
                        <p class="mt-3 text-sm font-medium text-slate-400">Kamera belum aktif</p>
                        <p class="mt-1 text-xs text-slate-500">Klik tombol di bawah untuk mulai scan.</p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="cameraActive ? stopCamera() : startCamera()"
                    :disabled="busy"
                    class="mt-3 flex w-full max-w-full items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition disabled:cursor-wait disabled:opacity-60"
                    :class="cameraActive ? 'bg-rose-600 hover:bg-rose-700' : 'bg-blue-900 hover:bg-blue-800'"
                >
                    <svg aria-hidden="true" focusable="false" x-show="! cameraActive" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                    <svg aria-hidden="true" focusable="false" x-show="cameraActive" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5h13.5v9H5.25z"/></svg>
                    <span x-text="cameraActive ? 'Stop Kamera' : 'Mulai Scan QR Code'">Mulai Scan QR Code</span>
                </button>

                <p x-show="lastScanned" x-cloak class="mt-2 block w-full min-w-0 break-all text-xs text-emerald-700">Terakhir terbaca: <span class="font-medium break-all" x-text="lastScanned"></span></p>
                <p x-show="cameraError" x-cloak class="mt-2 break-words text-xs text-rose-600" x-text="cameraError"></p>
            </div>

            <div class="min-w-0">
                <label for="barcode-input" class="block text-sm font-medium text-slate-700">Input Manual Nomor Aset</label>
                <div class="mt-1.5 flex min-w-0 gap-2">
                    <input
                        id="barcode-input"
                        type="text"
                        wire:model="barcodeInput"
                        wire:keydown.enter="searchAsset"
                        placeholder="Contoh: AST-2025-0001"
                        class="block w-full min-w-0 max-w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                    <button type="button" wire:click="searchAsset" wire:loading.attr="disabled" wire:target="searchAsset" class="shrink-0 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:opacity-60">
                        Cari
                    </button>
                </div>

                <div class="mt-4 rounded-xl bg-blue-50/70 p-4 text-xs text-blue-800 ring-1 ring-inset ring-blue-100">
                    <p class="font-semibold">Petunjuk</p>
                    <ol class="mt-2 list-decimal space-y-1 pl-4">
                        <li>Klik <strong>Mulai Scan QR Code</strong> dan izinkan akses kamera.</li>
                        <li>Arahkan kamera ke QR Code pada stiker aset.</li>
                        <li>Atau ketik nomor aset lalu tekan Enter / Cari.</li>
                    </ol>
                    <p class="mt-2 text-blue-700/80">Kamera memerlukan koneksi aman (HTTPS atau localhost).</p>
                </div>
            </div>
        </div>
    </section>

    @if ($showAssetInfo && $scannedAsset)
        <section wire:key="scanned-{{ $scannedAsset->id }}" class="w-full min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex min-w-0 flex-wrap items-start gap-4 sm:gap-5">
                <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 sm:h-24 sm:w-24">
                    @if ($scannedAsset->photoUrl())
                        <img src="{{ $scannedAsset->photoUrl() }}" alt="{{ $scannedAsset->name }}" class="h-full w-full object-cover">
                    @else
                        <svg aria-hidden="true" focusable="false" class="h-10 w-10 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"/></svg>
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <p class="break-words text-xs font-semibold uppercase tracking-widest text-slate-500">{{ $scannedAsset->assets_number }}</p>
                    <h2 class="mt-1 break-words text-xl font-semibold tracking-tight text-slate-900">{{ $scannedAsset->name }}</h2>
                    <p class="mt-0.5 break-words text-sm text-slate-500">{{ $scannedAsset->categoryAsset?->display_name ?? '-' }}@if ($scannedAsset->brand) · {{ $scannedAsset->brand }} @endif</p>
                    <div class="mt-3 flex min-w-0 flex-wrap gap-2">
                        <span class="inline-flex max-w-full items-center gap-1.5 break-words rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>{{ $scannedAsset->conditionAsset?->name ?? '-' }}</span>
                        <span class="inline-flex max-w-full items-center gap-1.5 break-words rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>{{ $scannedAsset->assetsStatus?->name ?? '-' }}</span>
                        @if ($latestMutation)
                            <span class="inline-flex max-w-full items-center break-words rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">{{ $latestMutation->transactionStatus?->name ?? 'Mutasi' }}</span>
                        @endif
                    </div>
                </div>

                <a href="{{ route('app.assets.show', $scannedAsset) }}" wire:navigate class="w-full shrink-0 rounded-xl border border-slate-200 px-3.5 py-2 text-center text-xs font-medium text-slate-700 hover:bg-slate-50 sm:w-auto sm:text-left">Detail aset</a>
            </div>

            <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="min-w-0">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Harga Beli</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-slate-900">Rp {{ number_format((float) $scannedAsset->price, 0, ',', '.') }}</dd>
                </div>
                <div class="min-w-0">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nilai Buku</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-slate-900">Rp {{ number_format((float) $scannedAsset->book_value, 0, ',', '.') }}</dd>
                </div>
                <div class="min-w-0">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Habis Nilai Buku</dt>
                    <dd class="mt-1 break-words text-sm font-medium text-slate-900">{{ $scannedAsset->book_value_expiry?->format('d M Y') ?? '-' }}</dd>
                </div>
                <div class="min-w-0">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Pemegang Saat Ini</dt>
                    <dd class="mt-1 break-words text-sm font-medium text-slate-900">{{ $latestMutation?->AssetsMutationemployee?->name ?? $latestMutation?->AssetsMutationlocation?->name ?? 'Di Gudang' }}</dd>
                </div>
            </dl>

            @if ($warnings !== [])
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Perlu perhatian</p>
                    <ul class="mt-2 space-y-1 text-sm text-amber-800">
                        @foreach ($warnings as $warning)
                            <li class="flex gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>{{ $warning }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Catat Monitoring</h2>
                    <p class="text-xs text-slate-500">Simpan kondisi terbaru aset setelah diperiksa.</p>
                </div>
            </div>

            <form wire:submit="saveMonitoring" class="mt-5 space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="monitoring-date" class="block text-sm font-medium text-slate-700">Tanggal Monitoring <span class="text-rose-600">*</span></label>
                        <input id="monitoring-date" type="date" max="{{ now()->toDateString() }}" wire:model="form.monitoring_date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.monitoring_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="new-condition" class="block text-sm font-medium text-slate-700">Kondisi Baru <span class="text-rose-600">*</span></label>
                        <select id="new-condition" wire:model="form.new_condition_id" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Pilih kondisi…</option>
                            @foreach ($conditions as $condition)
                                <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                            @endforeach
                        </select>
                        @error('form.new_condition_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="monitoring-desc" class="block text-sm font-medium text-slate-700">Catatan</label>
                    <textarea id="monitoring-desc" rows="3" wire:model="form.desc" placeholder="Hasil pemeriksaan, kerusakan, atau tindakan yang diperlukan…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                    @error('form.desc') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" wire:loading.attr="disabled" wire:target="saveMonitoring" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveMonitoring">Simpan Monitoring</span>
                        <span wire:loading wire:target="saveMonitoring">Menyimpan…</span>
                    </button>
                </div>
            </form>
        </section>

        <div class="grid gap-4 lg:grid-cols-3">
            <details class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <summary class="cursor-pointer text-sm font-semibold text-slate-900">Riwayat Mutasi <span class="ml-1 text-xs font-normal text-slate-500">({{ $mutations->count() }})</span></summary>
                <div class="mt-3 space-y-2">
                    @forelse ($mutations as $mutation)
                        <div class="rounded-lg border border-slate-100 px-3 py-2 text-xs">
                            <p class="font-medium text-slate-800">{{ $mutation->mutation_date?->format('d M Y') ?? '-' }} · {{ $mutation->transactionStatus?->name ?? '-' }}</p>
                            <p class="mt-0.5 break-words text-slate-500">{{ $mutation->AssetsMutationemployee?->name ?? '-' }} · {{ $mutation->AssetsMutationlocation?->name ?? '-' }}</p>
                        </div>
                    @empty
                        <p class="py-3 text-center text-xs text-slate-500">Belum ada mutasi.</p>
                    @endforelse
                </div>
            </details>

            <details class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <summary class="cursor-pointer text-sm font-semibold text-slate-900">Riwayat Monitoring <span class="ml-1 text-xs font-normal text-slate-500">({{ $monitorings->count() }})</span></summary>
                <div class="mt-3 space-y-2">
                    @forelse ($monitorings as $monitoring)
                        <div class="rounded-lg border border-slate-100 px-3 py-2 text-xs">
                            <p class="font-medium text-slate-800">{{ \Illuminate\Support\Carbon::parse($monitoring->monitoring_date)->format('d M Y') }}</p>
                            <p class="mt-0.5 break-words text-slate-500">{{ $monitoring->MonitoringoldCondition?->name ?? '-' }} → {{ $monitoring->MonitoringNewCondition?->name ?? '-' }}</p>
                        </div>
                    @empty
                        <p class="py-3 text-center text-xs text-slate-500">Belum ada monitoring.</p>
                    @endforelse
                </div>
            </details>

            <details class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <summary class="cursor-pointer text-sm font-semibold text-slate-900">Riwayat Pemeliharaan <span class="ml-1 text-xs font-normal text-slate-500">({{ $maintenances->count() }})</span></summary>
                <div class="mt-3 space-y-2">
                    @forelse ($maintenances as $maintenance)
                        <div class="rounded-lg border border-slate-100 px-3 py-2 text-xs">
                            <p class="font-medium text-slate-800">{{ \Illuminate\Support\Carbon::parse($maintenance->maintenance_date)->format('d M Y') }} · {{ $maintenance->service_type }}</p>
                            <p class="mt-0.5 break-words text-slate-500">Rp {{ number_format((float) $maintenance->service_cost, 0, ',', '.') }} · {{ $maintenance->location_service }}</p>
                        </div>
                    @empty
                        <p class="py-3 text-center text-xs text-slate-500">Belum ada pemeliharaan.</p>
                    @endforelse
                </div>
            </details>
        </div>
    @endif
</div>

<script>
    function monitoringScanner() {
        return {
            cameraActive: false,
            busy: false,
            cameraError: null,
            lastScanned: null,
            scanner: null,

            init() {
                window.addEventListener('beforeunload', () => this.stopCamera());
            },

            async loadLibrary() {
                if (window.Html5Qrcode) {
                    return;
                }

                await new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = @js(asset('js/html5-qrcode.min.js'));
                    script.onload = resolve;
                    script.onerror = () => reject(new Error('Gagal memuat pustaka scanner.'));
                    document.head.appendChild(script);
                });
            },

            async startCamera() {
                this.cameraError = null;
                this.busy = true;

                try {
                    await this.loadLibrary();

                    this.cameraActive = true;
                    await new Promise((resolve) => setTimeout(resolve, 150));

                    this.scanner = new window.Html5Qrcode('qr-reader-monitoring');

                    await this.scanner.start(
                        { facingMode: 'environment' },
                        {
                            fps: 10,
                            qrbox: (width, height) => {
                                const edge = Math.floor(Math.min(width, height) * 0.75);
                                return { width: edge, height: edge };
                            },
                            showTorchButtonIfSupported: true,
                        },
                        async (decodedText) => {
                            this.lastScanned = decodedText;
                            await this.stopCamera();

                            const scanMatch = decodedText.match(/\/asset\/scan\/([0-9a-f-]{36})/i);

                            if (scanMatch) {
                                this.$wire.scanAssetId(scanMatch[1]);
                                return;
                            }

                            let assetNumber = decodedText;

                            try {
                                const url = new URL(decodedText);
                                assetNumber = url.searchParams.get('asset') || decodedText;
                            } catch (error) {
                                const match = decodedText.match(/asset=([^&]+)/);
                                if (match) {
                                    assetNumber = decodeURIComponent(match[1]);
                                }
                            }

                            this.$wire.set('barcodeInput', assetNumber);
                            this.$wire.searchAsset();
                        },
                        () => {},
                    );
                } catch (error) {
                    this.cameraActive = false;
                    this.cameraError = error?.name === 'NotAllowedError'
                        ? 'Izin kamera ditolak. Silakan izinkan akses kamera di pengaturan browser.'
                        : 'Gagal mengakses kamera: ' + (error?.message || error);
                } finally {
                    this.busy = false;
                }
            },

            async stopCamera() {
                try {
                    if (this.scanner) {
                        await this.scanner.stop();
                        this.scanner.clear();
                    }
                } catch (error) {
                    // Scanner may already be stopped.
                } finally {
                    this.scanner = null;
                    this.cameraActive = false;
                }
            },
        };
    }
</script>
