<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetDisposal;
use App\Models\AssetMaintenance;
use App\Models\AssetMonitoring;
use App\Models\AssetMutation;
use App\Models\AssetPurchase;
use App\Models\AssetRequestItem;
use App\Models\AssetTax;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Models\MasterTaxType;
use App\Settings\GeneralSettings;
use App\Support\ExportProgress;
use App\Support\PdfMerger;
use App\Support\Wib;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocument;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Milon\Barcode\Facades\DNS2DFacade as DNS2D;
use Spatie\Activitylog\Models\Activity;

class ExportPdfController extends Controller
{
    public function assetRequests(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset::requests'), 403);

        try {
            $startDate = $request->filled('start_date') ? (string) $request->query('start_date') : null;
            $endDate = $request->filled('end_date') ? (string) $request->query('end_date') : null;
            $purchaseStatus = $request->filled('purchase_status') ? (string) $request->query('purchase_status') : null;

            $query = AssetRequestItem::query()
                ->select('asset_request_items.*')
                ->join('assets_requests', 'assets_requests.id', '=', 'asset_request_items.asset_request_id')
                ->with([
                    'assetRequest.department',
                    'assetRequest.subDepartment',
                    'assetRequest.cabangUnit',
                    'assetRequest.requestedBy',
                    'category',
                    'purchases',
                ])
                ->when($startDate, fn (Builder $query) => $query->whereDate('assets_requests.date', '>=', $startDate))
                ->when($endDate, fn (Builder $query) => $query->whereDate('assets_requests.date', '<=', $endDate))
                ->when(
                    $purchaseStatus && in_array($purchaseStatus, ['pending', 'in_progress', 'purchased', 'cancelled'], true),
                    fn (Builder $query) => $query->where('assets_requests.purchase_status', $purchaseStatus),
                );

            if (($user = $request->user()) !== null) {
                $query->whereHas('assetRequest', fn (Builder $query) => $query->visibleTo($user));
            }

            $data = $query
                ->orderByDesc('assets_requests.date')
                ->orderBy('asset_request_items.asset_name')
                ->get();

            $pdf = Pdf::loadView('exports.asset-requests', [
                'data' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-permintaan-barang-'.now()->format('Y-m-d').'.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset Requests PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data. Silakan coba lagi.',
            ], 500);
        }
    }

    public function assetPurchase(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset::purchase'), 403);

        try {
            $query = AssetPurchase::query()
                ->with(['category', 'condition', 'user'])
                ->when($request->filled('start_date'), fn (Builder $query) => $query->whereDate('purchase_date', '>=', $request->query('start_date')))
                ->when($request->filled('end_date'), fn (Builder $query) => $query->whereDate('purchase_date', '<=', $request->query('end_date')))
                ->when($request->filled('status_id'), fn (Builder $query) => $query->where('status_id', $request->query('status_id')))
                ->when($request->filled('location_id'), fn (Builder $query) => $query->where('location_id', $request->query('location_id')))
                ->when($request->filled('sub_location_id'), fn (Builder $query) => $query->where('sub_location_id', $request->query('sub_location_id')));

            $data = $query->orderBy('purchase_date', 'desc')->get();

            $pdf = Pdf::loadView('exports.asset-purchase', [
                'data' => $data,
                'startDate' => $request->query('start_date'),
                'endDate' => $request->query('end_date'),
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-pembelian-barang-'.now()->format('Y-m-d').'.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset Purchase PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data. Silakan coba lagi.',
            ], 500);
        }
    }

    public function asset(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset'), 403);

        try {
            /**
             * ========================
             * BASE QUERY (SUMBER UTAMA)
             * ========================
             * Jangan pakai with() & orderBy di sini
             */
            $baseQuery = Asset::query();

            // ========================
            // FILTER
            // ========================
            if ($request->start_date && $request->end_date) {
                $baseQuery->whereBetween('purchase_date', [
                    $request->start_date,
                    $request->end_date,
                ]);
            }

            if ($request->condition) {
                $baseQuery->where('condition_id', $request->condition);
            }

            if ($request->status) {
                $baseQuery->where('status_id', $request->status);
            }

            if ($request->location) {
                $baseQuery->whereHas('latestMutation', function ($q) use ($request) {
                    $q->where('location_id', $request->location);
                });
            }

            if ($request->sub_location) {
                $baseQuery->whereHas('latestMutation', function ($q) use ($request) {
                    $q->where('sub_location_id', $request->sub_location);
                });
            }

            // ========================
            // DATA UTAMA (TABEL BESAR)
            // ========================
            $data = (clone $baseQuery)
                ->with([
                    'categoryAsset',
                    'conditionAsset',
                    'assetsStatus',
                    'latestMutation.AssetsMutationlocation',
                    'latestMutation.AssetsMutationsubLocation',
                ])
                ->orderBy('purchase_date', 'desc')
                ->get();

            if ($data->isEmpty()) {
                return response()->json([
                    'error' => 'Tidak ada data aset untuk diekspor',
                ], 404);
            }

            // ========================
            // SUMMARY PER KATEGORI
            // ========================
            $summaryCategory = (clone $baseQuery)
                ->join('master_assets_category', 'assets.category_id', '=', 'master_assets_category.id')
                ->selectRaw('master_assets_category.name AS category_name, COUNT(*) AS total')
                ->groupBy('master_assets_category.name')
                ->get();

            // ========================
            // SUMMARY PER KONDISI
            // ========================
            $summaryCondition = (clone $baseQuery)
                ->join('master_assets_condition', 'assets.condition_id', '=', 'master_assets_condition.id')
                ->selectRaw('master_assets_condition.name AS condition_name, COUNT(*) AS total')
                ->groupBy('master_assets_condition.name')
                ->get();

            // ========================
            // SUMMARY PER STATUS
            // ========================
            $summaryStatus = (clone $baseQuery)
                ->join('master_assets_status', 'assets.status_id', '=', 'master_assets_status.id')
                ->selectRaw('master_assets_status.name AS status_name, COUNT(*) AS total')
                ->groupBy('master_assets_status.name')
                ->get();

            // ========================
            // PDF
            // ========================
            $pdf = Pdf::loadView('exports.asset', [
                'data' => $data,
                'summaryCategory' => $summaryCategory,
                'summaryCondition' => $summaryCondition,
                'summaryStatus' => $summaryStatus,
                'startDate' => $request->start_date,
                'endDate' => $request->end_date,
                'condition' => $request->condition,
                'status' => $request->status,
                'location' => $request->location,
                'sub_location' => $request->sub_location,
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-data-aset.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data aset. Silakan coba lagi.',
            ], 500);
        }
    }

    public function assetMonitoring(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset::monitoring'), 403);

        try {
            $query = AssetMonitoring::with(['assetMonitoring', 'MonitoringNewCondition']);

            if ($request->start_date && $request->end_date) {
                $query->whereBetween('monitoring_date', [$request->start_date, $request->end_date]);
            }

            if ($request->new_condition) {
                $query->where('new_condition_id', $request->new_condition);
            }

            $data = $query->orderBy('monitoring_date', 'desc')->get();

            if ($data->isEmpty()) {
                return response()->json([
                    'error' => 'Tidak ada data monitoring untuk diekspor',
                ], 404);
            }

            $pdf = Pdf::loadView('exports.asset-monitoring', [
                'data' => $data,
                'startDate' => $request->start_date,
                'endDate' => $request->end_date,
                'newCondition' => $request->new_condition,
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-riwayat-monitoring.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset Monitoring PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data monitoring. Silakan coba lagi.',
            ], 500);
        }
    }

    public function assetMutation(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset::mutation'), 403);

        try {
            $query = AssetMutation::with(['AssetsMutation', 'AssetsMutationlocation', 'AssetsMutationtransactionStatus', 'AssetsMutationemployee']);

            if ($request->start_date && $request->end_date) {
                $query->whereBetween('mutation_date', [$request->start_date, $request->end_date]);
            }

            if ($request->transaction_status) {
                $query->where('transaction_status_id', $request->transaction_status);
            }

            $data = $query->orderBy('mutation_date', 'desc')->get();

            if ($data->isEmpty()) {
                return response()->json([
                    'error' => 'Tidak ada data mutasi untuk diekspor',
                ], 404);
            }

            $pdf = Pdf::loadView('exports.asset-mutation', [
                'data' => $data,
                'startDate' => $request->start_date,
                'endDate' => $request->end_date,
                'transactionStatus' => $request->transaction_status,
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-mutasi-aset.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset Mutation PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data mutasi. Silakan coba lagi.',
            ], 500);
        }
    }

    public function assetMaintenance(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset::maintenance'), 403);

        try {
            $query = AssetMaintenance::with(['AssetMaintenance']);

            if ($request->start_date && $request->end_date) {
                $query->whereBetween('maintenance_date', [$request->start_date, $request->end_date]);
            }

            if ($request->service_type) {
                $query->where('service_type', $request->service_type);
            }

            $data = $query->orderBy('maintenance_date', 'desc')->get();

            if ($data->isEmpty()) {
                return response()->json([
                    'error' => 'Tidak ada data pemeliharaan untuk diekspor',
                ], 404);
            }

            $pdf = Pdf::loadView('exports.asset-maintenance', [
                'data' => $data,
                'startDate' => $request->start_date,
                'endDate' => $request->end_date,
                'serviceType' => $request->service_type,
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-pemeliharaan-aset.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset Maintenance PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data pemeliharaan. Silakan coba lagi.',
            ], 500);
        }
    }

    public function assetDisposal(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset::disposal'), 403);

        try {
            $query = AssetDisposal::query()
                ->with(['assetDisposals', 'petugas'])
                ->when($request->filled('start_date'), fn (Builder $query) => $query->whereDate('disposal_date', '>=', $request->query('start_date')))
                ->when($request->filled('end_date'), fn (Builder $query) => $query->whereDate('disposal_date', '<=', $request->query('end_date')))
                ->when($request->filled('disposal_process'), fn (Builder $query) => $query->where('disposal_process', $request->query('disposal_process')));

            $data = $query->orderBy('disposal_date', 'desc')->get();

            $pdf = Pdf::loadView('exports.asset-disposal', [
                'data' => $data,
                'startDate' => $request->query('start_date'),
                'endDate' => $request->query('end_date'),
                'disposalProcess' => $request->query('disposal_process'),
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-penghapusan-aset-'.now()->format('Y-m-d').'.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset Disposal PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data penghapusan. Silakan coba lagi.',
            ], 500);
        }
    }

    public function assetTax(Request $request)
    {
        abort_unless($request->user()?->can('view_any_asset::tax'), 403);

        try {
            $query = AssetTax::with(['asset', 'taxType']);

            // Filter by tax type
            if ($request->tax_type_id) {
                $query->where('tax_type_id', $request->tax_type_id);
            }

            // Filter by tax year
            if ($request->tax_year) {
                $query->where('tax_year', $request->tax_year);
            }

            // Filter by payment status
            if ($request->payment_status) {
                $query->where('payment_status', $request->payment_status);
            }

            // Filter by due date range
            if ($request->due_date_start && $request->due_date_end) {
                $query->whereBetween('due_date', [$request->due_date_start, $request->due_date_end]);
            } elseif ($request->due_date_start) {
                $query->whereDate('due_date', '>=', $request->due_date_start);
            } elseif ($request->due_date_end) {
                $query->whereDate('due_date', '<=', $request->due_date_end);
            }

            // Filter by payment date range
            if ($request->payment_date_start && $request->payment_date_end) {
                $query->whereBetween('payment_date', [$request->payment_date_start, $request->payment_date_end]);
            } elseif ($request->payment_date_start) {
                $query->whereDate('payment_date', '>=', $request->payment_date_start);
            } elseif ($request->payment_date_end) {
                $query->whereDate('payment_date', '<=', $request->payment_date_end);
            }

            $data = $query->orderBy('due_date', 'desc')->get();

            $pdf = Pdf::loadView('exports.asset-tax', [
                'data' => $data,
                'filters' => [
                    'tax_type' => $request->tax_type_id ? MasterTaxType::find($request->tax_type_id)?->name : 'Semua',
                    'tax_year' => $request->tax_year ?? 'Semua',
                    'payment_status' => $request->payment_status ?? 'Semua',
                    'due_date_start' => $request->due_date_start,
                    'due_date_end' => $request->due_date_end,
                    'payment_date_start' => $request->payment_date_start,
                    'payment_date_end' => $request->payment_date_end,
                ],
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-pembayaran-pajak-aset-'.now()->format('Y-m-d').'.pdf');
        } catch (\Exception $e) {
            \Log::error('Export Asset Tax PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal mengekspor data pajak. Silakan coba lagi.',
            ], 500);
        }
    }

    public function atkPickups(Request $request)
    {
        abort_unless($request->user()?->can('view_any_atk'), 403);

        $startDate = $request->filled('start_date') ? (string) $request->query('start_date') : null;
        $endDate = $request->filled('end_date') ? (string) $request->query('end_date') : null;
        $q = trim((string) $request->query('q', ''));

        try {
            $query = AtkStockMovement::query()
                ->with(['item', 'user'])
                ->where('type', 'out')
                ->when($startDate, fn (Builder $query) => $query->whereDate('movement_date', '>=', $startDate))
                ->when($endDate, fn (Builder $query) => $query->whereDate('movement_date', '<=', $endDate))
                ->when($q !== '', function (Builder $query) use ($q) {
                    $term = '%'.$q.'%';
                    $query->where(fn (Builder $query) => $query
                        ->where('recipient_name', 'like', $term)
                        ->orWhere('department_name', 'like', $term)
                        ->orWhere('purpose', 'like', $term)
                        ->orWhere('notes', 'like', $term)
                        ->orWhereHas('item', fn (Builder $query) => $query->where('name', 'like', $term)));
                });

            $movements = $query
                ->orderByDesc('movement_date')
                ->orderByDesc('created_at')
                ->get();

            $summary = [
                'transactions' => $movements->count(),
                'units' => (int) $movements->sum('quantity'),
                'recipients' => $movements->pluck('recipient_name')->filter()->unique()->count(),
            ];

            $pdf = Pdf::loadView('exports.atk-pickups', [
                'movements' => $movements,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'q' => $q,
                'summary' => $summary,
            ])->setPaper('a4', 'landscape');

            return $pdf->stream('laporan-pengambilan-atk.pdf');
        } catch (\Throwable $e) {
            \Log::error('Export ATK Pickups PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal membuat laporan pengambilan ATK. Silakan coba lagi.',
            ], 500);
        }
    }

    public function atkStock(Request $request)
    {
        abort_unless($request->user()?->can('view_any_atk'), 403);

        $q = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = (string) $request->query('status', '');
        $threshold = (int) app(GeneralSettings::class)->atk_low_stock_threshold;

        try {
            $query = AtkItem::query()
                ->when($q !== '', function (Builder $query) use ($q): void {
                    $term = '%'.$q.'%';
                    $query->where(fn (Builder $query) => $query
                        ->where('name', 'like', $term)
                        ->orWhere('barcode', 'like', $term)
                        ->orWhere('category', 'like', $term)
                        ->orWhere('notes', 'like', $term));
                })
                ->when($category !== '', fn (Builder $query) => $query->where('category', $category))
                ->when($status === 'out', fn (Builder $query) => $query->where('stock', '<=', 0))
                ->when($status === 'low', fn (Builder $query) => $query->where('stock', '>', 0)->lowStock($threshold))
                ->when($status === 'safe', fn (Builder $query) => $query
                    ->where('stock', '>', 0)
                    ->whereRaw('stock > case when min_stock > 0 then min_stock else ? end', [$threshold]));

            $summaryRow = (clone $query)
                ->selectRaw(
                    'count(*) as items_total,
                    coalesce(sum(stock), 0) as stock_total,
                    coalesce(sum(stock * price), 0) as stock_value,
                    sum(case when stock <= 0 then 1 else 0 end) as out_count,
                    sum(case when stock > 0 and stock <= case when min_stock > 0 then min_stock else ? end then 1 else 0 end) as low_count',
                    [$threshold],
                )
                ->first();

            $summary = [
                'items_total' => (int) ($summaryRow?->items_total ?? 0),
                'stock_total' => (int) ($summaryRow?->stock_total ?? 0),
                'stock_value' => (float) ($summaryRow?->stock_value ?? 0),
                'out_count' => (int) ($summaryRow?->out_count ?? 0),
                'low_count' => (int) ($summaryRow?->low_count ?? 0),
            ];

            $items = $query->orderBy('name')->get();

            $pdf = Pdf::loadView('exports.atk-stock', [
                'items' => $items,
                'summary' => $summary,
                'q' => $q,
                'category' => $category,
                'status' => $status,
                'threshold' => $threshold,
            ])->setPaper('a4', 'landscape');

            return $pdf->stream('laporan-stok-atk.pdf');
        } catch (\Throwable $e) {
            \Log::error('Export ATK Stock PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal membuat laporan stok ATK. Silakan coba lagi.',
            ], 500);
        }
    }

    public function atkStockIn(Request $request)
    {
        abort_unless($request->user()?->can('view_any_atk'), 403);

        $startDate = $request->filled('start_date') ? (string) $request->query('start_date') : null;
        $endDate = $request->filled('end_date') ? (string) $request->query('end_date') : null;
        $q = trim((string) $request->query('q', ''));

        try {
            $query = AtkStockMovement::query()
                ->with(['item', 'user', 'lot'])
                ->where('type', 'in')
                ->when($startDate, fn (Builder $query) => $query->whereDate('movement_date', '>=', $startDate))
                ->when($endDate, fn (Builder $query) => $query->whereDate('movement_date', '<=', $endDate))
                ->when($q !== '', function (Builder $query) use ($q) {
                    $term = '%'.$q.'%';
                    $query->where(fn (Builder $query) => $query
                        ->where('notes', 'like', $term)
                        ->orWhereHas('item', fn (Builder $query) => $query
                            ->where('name', 'like', $term)
                            ->orWhere('barcode', 'like', $term)
                            ->orWhere('category', 'like', $term))
                        ->orWhereHas('user', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                        ->where('firstname', 'like', $term)
                        ->orWhere('lastname', 'like', $term)
                        ->orWhere('username', 'like', $term))));
                });

            $movements = $query
                ->orderByDesc('movement_date')
                ->orderByDesc('created_at')
                ->get();

            $summary = [
                'transactions' => $movements->count(),
                'units' => (int) $movements->sum('quantity'),
                'items' => $movements->pluck('atk_item_id')->filter()->unique()->count(),
                'active_lots' => $movements->filter(fn (AtkStockMovement $movement): bool => $movement->lot !== null && (int) $movement->lot->remaining > 0)->count(),
                'remaining' => (int) $movements->sum(fn (AtkStockMovement $movement): int => (int) ($movement->lot?->remaining ?? 0)),
            ];

            $pdf = Pdf::loadView('exports.atk-stock-in', [
                'movements' => $movements,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'q' => $q,
                'summary' => $summary,
            ])->setPaper('a4', 'landscape');

            return $pdf->stream('laporan-riwayat-stok-masuk-atk.pdf');
        } catch (\Throwable $e) {
            \Log::error('Export ATK Stock In PDF Error: '.$e->getMessage());

            return response()->json([
                'error' => 'Gagal membuat laporan riwayat stok masuk ATK. Silakan coba lagi.',
            ], 500);
        }
    }

    public function activityLog(Request $request)
    {
        abort_if(
            ! $request->filled('start_date') || ! $request->filled('end_date'),
            422,
            'Rentang tanggal wajib dipilih.',
        );

        $startDate = (string) $request->query('start_date');
        $endDate = (string) $request->query('end_date');

        abort_if(strtotime($startDate) === false || strtotime($endDate) === false, 422, 'Tanggal tidak valid.');
        abort_if($endDate < $startDate, 422, 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.');

        try {
            $activities = Activity::query()
                ->causedBy($request->user())
                ->whereBetween('created_at', [
                    Carbon::parse($startDate, Wib::TIMEZONE)->startOfDay()->utc(),
                    Carbon::parse($endDate, Wib::TIMEZONE)->endOfDay()->utc(),
                ])
                ->orderByDesc('created_at')
                ->get();

            $pdf = Pdf::loadView('exports.activity-log', [
                'activities' => $activities,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ])->setPaper('a4', 'portrait');

            return $pdf->download(
                'laporan-pekerjaan-'.($request->user()?->username ?? 'pengguna').'-'.$startDate.'-'.$endDate.'.pdf',
            );
        } catch (\Exception $e) {
            \Log::error('Export Activity Log PDF Error: '.$e->getMessage());

            return response()->json(['error' => 'Gagal mengekspor log aktivitas. Silakan coba lagi.'], 500);
        }
    }

    public function progress(Request $request)
    {
        abort_unless($request->user() !== null, 403);

        $progress = ExportProgress::get(is_string($request->query('key')) ? (string) $request->query('key') : null);

        return response()->json($progress ?? [
            'done' => 0,
            'total' => 0,
            'percent' => 0,
            'stage' => null,
        ]);
    }

    private const BULK_PROFILE_LIMIT = 200;

    private const PROFILE_JOB_BATCH_SIZE = 10;

    private const PROFILE_JOB_MAX_ASSETS = 2000;

    private const PROFILE_JOB_TTL = 7200;

    public function assetProfileBulk(Request $request)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $ids = [];

        try {
            $rawIds = $request->input('ids');
            $ids = collect(is_array($rawIds) ? $rawIds : explode(',', (string) $rawIds))
                ->map(fn ($id): string => trim((string) $id))
                ->filter()
                ->unique()
                ->values()
                ->all();

            if ($ids === []) {
                return redirect()->back()->with('error', 'Tidak ada asset yang dipilih');
            }

            if (count($ids) > self::BULK_PROFILE_LIMIT) {
                return response(
                    'Maksimal '.self::BULK_PROFILE_LIMIT.' aset untuk sekali cetak profil. Silakan pilih lebih sedikit aset.',
                    422,
                )->header('Content-Type', 'text/plain; charset=UTF-8');
            }

            $progressKey = is_string($request->input('progress_key')) ? (string) $request->input('progress_key') : null;
            $totalAssets = Asset::query()->whereIn('id', $ids)->count();

            if ($totalAssets === 0) {
                return redirect()->back()->with('error', 'Asset tidak ditemukan');
            }

            ExportProgress::start($progressKey, $totalAssets * 2 + 1, 'Menyiapkan halaman profil…');

            if (function_exists('set_time_limit')) {
                @set_time_limit(300);
            }

            $memoryLimit = ini_get('memory_limit');

            if ($memoryLimit !== false && $memoryLimit !== '-1') {
                $limitBytes = (int) $memoryLimit * match (strtolower(substr($memoryLimit, -1))) {
                    'g' => 1073741824,
                    'm' => 1048576,
                    'k' => 1024,
                    default => 1,
                };

                if ($limitBytes < 536870912) {
                    @ini_set('memory_limit', '512M');
                }
            }

            $selectedSections = explode(',', (string) $request->get('sections', 'asset_info'));
            $documentPaths = [];
            $rendered = 0;
            $chunkSize = 10;

            try {
                // Render in small chunks so Dompdf can share images/fonts across
                // a few pages while memory stays well below PHP's limit.
                $style = '';
                $chunkHtmls = [];
                $chunkBodies = [];

                $flushChunk = function () use (&$style, &$chunkHtmls, &$chunkBodies, &$documentPaths, $progressKey): void {
                    if ($chunkHtmls === []) {
                        return;
                    }

                    $expectedPages = count($chunkHtmls);
                    $combined = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>'.$style.'</style></head><body>'
                        .implode('<div style="page-break-after: always;"></div>', $chunkBodies)
                        .'</body></html>';

                    $pdf = Pdf::loadHTML($combined)->setPaper('a4', 'portrait');
                    $pdf->render();

                    if ($pdf->getDomPDF()->getCanvas()->get_page_count() <= $expectedPages) {
                        $documentPath = tempnam(sys_get_temp_dir(), 'profile_');

                        if ($documentPath === false) {
                            throw new \RuntimeException('Gagal membuat berkas sementara PDF.');
                        }

                        $documentPaths[] = $documentPath;
                        file_put_contents($documentPath, $pdf->output());
                        ExportProgress::advance($progressKey, $expectedPages, 'Membuat PDF…');
                    } else {
                        // A long asset overflowed this chunk — fit each one separately.
                        foreach ($chunkHtmls as $chunkHtml) {
                            $documentPath = tempnam(sys_get_temp_dir(), 'profile_');

                            if ($documentPath === false) {
                                throw new \RuntimeException('Gagal membuat berkas sementara PDF.');
                            }

                            $documentPaths[] = $documentPath;
                            file_put_contents($documentPath, $this->renderProfilePdf($chunkHtml, 1)->output());
                            ExportProgress::advance($progressKey, 1, 'Membuat PDF…');
                        }
                    }

                    $chunkHtmls = [];
                    $chunkBodies = [];
                };

                foreach ($ids as $id) {
                    $asset = Asset::query()
                        ->with(['categoryAsset.fields', 'assetsStatus', 'conditionAsset', 'AssetTransactionStatus'])
                        ->find($id);

                    if ($asset === null) {
                        continue;
                    }

                    $html = view('exports.asset-profile', [
                        'asset' => $asset,
                        'selectedSections' => $selectedSections,
                        'qrCode' => null,
                    ])->render();

                    if ($style === '' && preg_match('/<style>(.*?)<\/style>/s', $html, $match)) {
                        $style = $match[1];
                    }

                    if (! preg_match('/<body>(.*?)<\/body>/s', $html, $match)) {
                        continue;
                    }

                    $chunkHtmls[] = $html;
                    $chunkBodies[] = $match[1];
                    $rendered++;
                    ExportProgress::advance($progressKey, 1, 'Menyiapkan halaman '.$rendered.'/'.$totalAssets.'…');

                    if (count($chunkHtmls) >= $chunkSize) {
                        $flushChunk();
                    }
                }

                $flushChunk();

                if ($rendered === 0) {
                    return redirect()->back()->with('error', 'Asset tidak ditemukan');
                }

                $merged = PdfMerger::mergeFiles($documentPaths);
                ExportProgress::finish($progressKey, 'Menyelesaikan PDF…');
            } finally {
                foreach ($documentPaths as $documentPath) {
                    @unlink($documentPath);
                }
            }

            $filename = 'profil-aset-terpilih-'.date('Y-m-d').'.pdf';

            return response($merged, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                'Content-Length' => (string) strlen($merged),
            ]);
        } catch (\Throwable $e) {
            \Log::error('Export Asset Profile Bulk PDF Error: '.$e->getMessage(), [
                'exception' => $e,
                'ids' => $ids,
            ]);

            return response('Gagal mencetak profil aset. Silakan coba lagi atau pilih lebih sedikit aset.', 500)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }
    }

    public function startAssetProfileBulkJob(Request $request)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $rawIds = collect(is_array($request->input('ids')) ? $request->input('ids') : explode(',', (string) $request->input('ids')))
            ->map(fn ($id): string => trim((string) $id))
            ->filter()
            ->unique()
            ->values();

        if ($rawIds->isEmpty()) {
            return $this->profileTextError('Tidak ada aset yang dipilih.', 422);
        }

        if ($rawIds->count() > self::PROFILE_JOB_MAX_ASSETS) {
            return $this->profileTextError(
                'Maksimal '.self::PROFILE_JOB_MAX_ASSETS.' aset untuk sekali cetak profil. Silakan pilih lebih sedikit aset.',
                422,
            );
        }

        $ids = $rawIds->all();
        $existing = Asset::query()
            ->whereIn('id', $ids)
            ->pluck('id')
            ->map(fn ($id): string => (string) $id)
            ->flip();
        $orderedIds = array_values(array_filter($ids, fn (string $id): bool => $existing->has($id)));

        if ($orderedIds === []) {
            return $this->profileTextError('Asset tidak ditemukan.', 404);
        }

        $this->pruneProfileJobs();

        $job = bin2hex(random_bytes(12));
        $directory = $this->profileJobDirectory($job);

        if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) {
            return $this->profileTextError('Gagal menyiapkan penyimpanan sementara untuk PDF profil.');
        }

        $sections = collect(explode(',', (string) $request->input('sections', 'asset_info')))
            ->map(fn (string $section): string => trim($section))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($sections === []) {
            $sections = ['asset_info'];
        }

        $progressKey = $this->profileProgressKeyFromRequest($request);
        $total = count($orderedIds);
        $meta = [
            'user_id' => (string) $request->user()->getKey(),
            'ids' => $orderedIds,
            'total' => $total,
            'done' => 0,
            'next_file' => 0,
            'sections' => $sections,
            'progress_key' => $progressKey,
            'created_at' => time(),
        ];

        if (@file_put_contents($directory.'/meta.json', json_encode($meta), LOCK_EX) === false) {
            @rmdir($directory);

            return $this->profileTextError('Gagal menyimpan sesi cetak profil.');
        }

        ExportProgress::start($progressKey, $total, 'Menyiapkan profil 0/'.$total.'…');

        return response()->json([
            'job' => $job,
            'total' => $total,
        ]);
    }

    public function processAssetProfileBulkJob(Request $request, string $job)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $meta = $this->loadProfileJob($request, $job);

        if ($meta === null) {
            return $this->profileTextError('Sesi cetak profil tidak ditemukan atau sudah kedaluwarsa. Silakan ulangi cetak profil.', 404);
        }

        $total = (int) $meta['total'];
        $position = (int) $meta['done'];

        if ($position >= $total) {
            return response()->json(['done' => $position, 'total' => $total, 'completed' => true]);
        }

        if (function_exists('set_time_limit')) {
            @set_time_limit(120);
        }

        $this->raiseProfileMemoryLimit();

        $directory = $this->profileJobDirectory($job);
        $progressKey = is_string($meta['progress_key'] ?? null) ? (string) $meta['progress_key'] : null;
        $sections = is_array($meta['sections'] ?? null) && $meta['sections'] !== [] ? $meta['sections'] : ['asset_info'];
        $nextFile = max(0, (int) ($meta['next_file'] ?? 0));
        $batchIds = array_slice($meta['ids'], $position, self::PROFILE_JOB_BATCH_SIZE);

        $relations = ['categoryAsset.fields', 'assetsStatus', 'conditionAsset', 'AssetTransactionStatus'];

        if (in_array('mutations', $sections, true)) {
            $relations[] = 'AssetsMutation.AssetsMutationtransactionStatus';
            $relations[] = 'AssetsMutation.AssetsMutationemployee';
            $relations[] = 'AssetsMutation.AssetsMutationlocation';
        }

        if (in_array('monitoring', $sections, true)) {
            $relations[] = 'assetMonitoring.MonitoringoldCondition';
            $relations[] = 'assetMonitoring.MonitoringNewCondition';
            $relations[] = 'assetMonitoring.user';
        }

        if (in_array('maintenance', $sections, true)) {
            $relations[] = 'AssetMaintenance';
        }

        if (in_array('taxes', $sections, true)) {
            $relations[] = 'taxes.taxType';
        }

        $assets = Asset::query()
            ->with($relations)
            ->whereIn('id', $batchIds)
            ->get()
            ->keyBy(fn (Asset $asset): string => (string) $asset->getKey());

        $style = '';

        foreach ($batchIds as $id) {
            $asset = $assets->get((string) $id);

            if ($asset === null) {
                continue;
            }

            try {
                $html = view('exports.asset-profile', [
                    'asset' => $asset,
                    'selectedSections' => $sections,
                    'qrCode' => null,
                    'photoMaxDimension' => 400,
                    'photoQuality' => 65,
                ])->render();
            } catch (\Throwable $exception) {
                report($exception);

                continue;
            }

            if ($style === '' && preg_match('/<style>(.*?)<\/style>/s', $html, $match)) {
                $style = $match[1];
            }

            if (! preg_match('/<body[^>]*>(.*?)<\/body>/s', $html, $match)) {
                continue;
            }

            try {
                $path = $directory.'/'.sprintf('sheet-%05d.html', $nextFile++);

                if (@file_put_contents($path, $match[1]) === false) {
                    throw new \RuntimeException('Gagal menyimpan halaman profil sementara.');
                }
            } catch (\Throwable $exception) {
                report($exception);

                return $this->profileTextError('Gagal memproses halaman cetak profil. Silakan coba lagi.', 500);
            }
        }

        if ($style !== '' && ! is_file($directory.'/style.css')) {
            if (@file_put_contents($directory.'/style.css', $style) === false) {
                return $this->profileTextError('Gagal menyimpan style halaman cetak profil.');
            }
        }

        // Remove the old binary PDF parts if a job was resumed from a previous version.
        foreach (glob($directory.'/part-*.pdf') ?: [] as $stalePart) {
            @unlink($stalePart);
        }

        $position += count($batchIds);
        $meta['done'] = $position;
        $meta['next_file'] = $nextFile;

        if (@file_put_contents($directory.'/meta.json', json_encode($meta), LOCK_EX) === false) {
            return $this->profileTextError('Gagal memperbarui sesi cetak profil.');
        }

        ExportProgress::advance($progressKey, count($batchIds), 'Menyiapkan profil '.min($position, $total).'/'.$total.'…');

        $completed = $position >= $total;

        if ($completed) {
            ExportProgress::finish($progressKey, 'Menyiapkan halaman cetak…');
        }

        return response()->json([
            'done' => $position,
            'total' => $total,
            'completed' => $completed,
        ]);
    }

    public function downloadAssetProfileBulkJob(Request $request, string $job)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $meta = $this->loadProfileJob($request, $job);

        if ($meta === null) {
            return $this->profileTextError('Sesi cetak profil tidak ditemukan atau sudah kedaluwarsa. Silakan ulangi cetak profil.', 404);
        }

        $total = (int) $meta['total'];
        $done = (int) $meta['done'];

        if ($done < $total) {
            return $this->profileTextError('Halaman cetak profil masih diproses. Silakan tunggu sebentar.', 409);
        }

        $directory = $this->profileJobDirectory($job);
        $files = glob($directory.'/sheet-*.html') ?: [];
        sort($files, SORT_STRING);

        if ($files === []) {
            $this->deleteProfileJob($job);

            return $this->profileTextError('Tidak ada halaman profil yang berhasil dibuat. Silakan coba lagi.');
        }

        if (function_exists('set_time_limit')) {
            @set_time_limit(300);
        }

        $this->raiseProfileMemoryLimit();

        $stylePath = $directory.'/style.css';
        $style = is_file($stylePath) ? (string) @file_get_contents($stylePath) : '';
        $progressKey = is_string($meta['progress_key'] ?? null) ? (string) $meta['progress_key'] : null;
        ExportProgress::finish($progressKey, 'Halaman cetak profil siap.');

        $filename = 'profil-aset-terpilih-'.date('Y-m-d').'.html';
        $head = $this->profilePrintDocumentHead($style, $total);
        $tail = $this->profilePrintDocumentTail();

        return response()->stream(function () use ($files, $head, $tail, $job): void {
            echo $head;

            foreach ($files as $file) {
                echo '<section class="profile-print-page"><div class="profile-print-content">';
                readfile($file);
                echo '</div></section>';
            }

            echo $tail;
            $this->deleteProfileJob($job);
        }, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="'.$filename.'"; filename*=UTF-8\'\''.rawurlencode($filename),
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function assetProfile(Request $request, $id)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        try {
            // Parse selected sections first
            $selectedSections = explode(',', $request->get('sections', 'asset_info'));

            // Build query with conditional eager loading based on selected sections
            $query = Asset::query();

            // Always load basic info
            if (in_array('asset_info', $selectedSections) || in_array('financial_info', $selectedSections)) {
                $query->with(['categoryAsset.fields', 'assetsStatus', 'conditionAsset', 'AssetTransactionStatus']);
            }

            // Conditionally load relations only if section is selected
            if (in_array('mutations', $selectedSections)) {
                $query->with([
                    'latestMutation.AssetsMutationtransactionStatus',
                    'latestMutation.AssetsMutationemployee',
                    'latestMutation.AssetsMutationlocation',
                    'AssetsMutation' => function ($q) {
                        $q->with(['AssetsMutationtransactionStatus', 'AssetsMutationemployee', 'AssetsMutationlocation'])
                            ->latest()->limit(50); // Limit to last 50 mutations
                    },
                ]);
            }

            if (in_array('monitoring', $selectedSections)) {
                $query->with(['assetMonitoring' => function ($q) {
                    $q->with(['MonitoringoldCondition', 'MonitoringNewCondition', 'user'])
                        ->latest()->limit(30); // Limit to last 30 monitoring records
                }]);
            }

            if (in_array('maintenance', $selectedSections)) {
                $query->with(['AssetMaintenance' => function ($q) {
                    $q->latest()->limit(30); // Limit to last 30 maintenance records
                }]);
            }

            if (in_array('taxes', $selectedSections)) {
                $query->with(['taxes' => function ($q) {
                    $q->with('taxType')->latest();
                }]);
            }

            $asset = $query->findOrFail($id);

            // Generate QR Code
            $qrCode = null;
            if (in_array('qr_code', $selectedSections)) {
                $qrCode = base64_encode(DNS2D::getBarcodeSVG($asset->assets_number, 'QRCODE', 5, 5));
            }

            $html = view('exports.asset-profile', [
                'asset' => $asset,
                'selectedSections' => $selectedSections,
                'qrCode' => $qrCode,
            ])->render();

            $pdf = $this->renderProfilePdf($html, 1);

            return $pdf->download('profil-aset-'.$asset->assets_number.'-'.date('Y-m-d').'.pdf');
        } catch (ModelNotFoundException $e) {
            \Log::error('Asset Profile Not Found: '.$e->getMessage());

            return response()->json([
                'error' => 'Aset tidak ditemukan',
            ], 404);
        } catch (\Throwable $e) {
            \Log::error('Export Asset Profile PDF Error: '.$e->getMessage());
            \Log::error('Stack trace: '.$e->getTraceAsString());

            return response()->json([
                'error' => 'Gagal mengekspor profil aset.',
            ], 500);
        }
    }

    private function profilePrintDocumentHead(string $style, int $total): string
    {
        $count = number_format($total, 0, ',', '.');

        return '<!DOCTYPE html>'
            .'<html lang="id">'
            .'<head>'
            .'<meta charset="utf-8">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1">'
            .'<title>Cetak Profil Aset - '.$count.' Aset</title>'
            .'<style>'.$style.'</style>'
            .'<style>'
            .'@page{size:A4 portrait;margin:12mm 16mm 14mm 18mm;}'
            .'html,body{margin:0;padding:0;}'
            .'body.profile-print-body{background:#e2e8f0;-webkit-print-color-adjust:exact !important;print-color-adjust:exact !important;}'
            .'.profile-print-toolbar{position:sticky;top:0;z-index:50;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:10px;padding:12px 16px;background:#0f172a;color:#fff;font-family:Arial,Helvetica,sans-serif;box-shadow:0 2px 10px rgba(15,23,42,.25);}'
            .'.profile-print-toolbar h1{margin:0;font-size:14px;font-weight:700;}'
            .'.profile-print-toolbar p{margin:2px 0 0;font-size:11px;color:#cbd5e1;}'
            .'.profile-print-toolbar button{padding:10px 22px;font-size:13px;font-weight:700;background:#1d4ed8;color:#fff;border:0;border-radius:8px;cursor:pointer;font-family:inherit;}'
            .'.profile-print-toolbar button:hover{background:#1e3a8a;}'
            .'.profile-print-page{width:210mm;height:297mm;padding:12mm 16mm 14mm 18mm;box-sizing:border-box;background:#fff;margin:8mm auto;box-shadow:0 3px 14px rgba(15,23,42,.18);overflow:hidden;page-break-after:always;break-after:page;}'
            .'.profile-print-content{width:100%;height:100%;overflow:hidden;}'
            .'.profile-print-page.compact-3{font-size:7px;line-height:1.12;}'
            .'.profile-print-page.compact-3 .report-title{font-size:10px;margin-bottom:4px;}'
            .'.profile-print-page.compact-3 .section{margin-bottom:4px;}'
            .'.profile-print-page.compact-3 .section-title{font-size:9px;padding:3px 6px;margin-bottom:3px;}'
            .'.profile-print-page.compact-3 .info-table td{padding:1.5px 4px;}'
            .'.profile-print-page.compact-3 .asset-image{width:64px;height:48px;padding:2px;}'
            .'.profile-print-page.compact-3 .report-verification{margin-top:4px;padding-top:3px;}'
            .'@media print{body.profile-print-body{background:#fff !important;}.profile-print-toolbar{display:none !important;}.profile-print-page{width:auto;height:auto;min-height:0;margin:0;padding:0;box-shadow:none;overflow:visible;page-break-after:always;break-after:page;}.profile-print-page:last-of-type{page-break-after:auto;break-after:auto;}.profile-print-content{width:auto;height:auto;overflow:visible;}}'
            .'</style>'
            .'</head>'
            .'<body class="profile-print-body">'
            .'<div class="profile-print-toolbar">'
            .'<div><h1>Profil Aset — '.$count.' aset</h1><p>Atur kertas A4 dan scale 100%, lalu klik Cetak / Simpan PDF. Setiap aset dicetak pada halaman terpisah.</p></div>'
            .'<button type="button" onclick="window.print()">Cetak / Simpan PDF</button>'
            .'</div>';
    }

    private function profilePrintDocumentTail(): string
    {
        return '<script>'
            .'(function(){'
            .'function imagesReady(){'
            .'return new Promise(function(resolve){'
            .'var pending=Array.prototype.slice.call(document.images).filter(function(img){return !img.complete;});'
            .'if(!pending.length){resolve();return;}'
            .'var left=pending.length;var done=function(){if(--left<=0){resolve();}};'
            .'pending.forEach(function(img){img.addEventListener("load",done,{once:true});img.addEventListener("error",done,{once:true});});'
            .'setTimeout(resolve,5000);'
            .'});'
            .'}'
            .'function fitPage(page){'
            .'var content=page.querySelector(".profile-print-content");if(!content){return;}'
            .'var classes=["compact-1","compact-2","compact-3"];'
            .'for(var i=0;i<classes.length;i++){'
            .'if(content.scrollHeight<=content.clientHeight+1){return;}'
            .'page.classList.add(classes[i]);'
            .'}'
            .'}'
            .'imagesReady().then(function(){'
            .'requestAnimationFrame(function(){'
            .'Array.prototype.forEach.call(document.querySelectorAll(".profile-print-page"),fitPage);'
            .'window.setTimeout(function(){window.print();},300);'
            .'});'
            .'});'
            .'})();'
            .'</script>'
            .'</body>'
            .'</html>';
    }

    private function raiseProfileMemoryLimit(): void
    {
        $memoryLimit = ini_get('memory_limit');

        if ($memoryLimit === false || $memoryLimit === '-1') {
            return;
        }

        $limitBytes = (int) $memoryLimit * match (strtolower(substr($memoryLimit, -1))) {
            'g' => 1073741824,
            'm' => 1048576,
            'k' => 1024,
            default => 1,
        };

        if ($limitBytes < 536870912) {
            @ini_set('memory_limit', '512M');
        }
    }

    private function profileProgressKeyFromRequest(Request $request): ?string
    {
        $key = $request->input('progress_key');

        return is_string($key) && preg_match('/^[A-Za-z0-9_-]{8,80}$/', $key) === 1 ? $key : null;
    }

    private function profileTextError(string $message, int $status = 500)
    {
        return response($message, $status, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function profileJobsRoot(): string
    {
        return storage_path('app/export-profile-jobs');
    }

    private function profileJobDirectory(string $job): string
    {
        return $this->profileJobsRoot().'/'.$job;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function loadProfileJob(Request $request, string $job): ?array
    {
        if (preg_match('/^[a-f0-9]{24}$/', $job) !== 1) {
            return null;
        }

        $metaPath = $this->profileJobDirectory($job).'/meta.json';

        if (! is_file($metaPath)) {
            return null;
        }

        if (time() - (int) @filemtime($metaPath) > self::PROFILE_JOB_TTL) {
            $this->deleteProfileJob($job);

            return null;
        }

        $meta = json_decode((string) @file_get_contents($metaPath), true);

        if (! is_array($meta) || ! isset($meta['user_id'], $meta['ids'], $meta['total'], $meta['done']) || ! is_array($meta['ids'])) {
            return null;
        }

        if ((string) $meta['user_id'] !== (string) $request->user()?->getKey()) {
            return null;
        }

        return $meta;
    }

    private function deleteProfileJob(string $job): void
    {
        if (preg_match('/^[a-f0-9]{24}$/', $job) !== 1) {
            return;
        }

        $directory = $this->profileJobDirectory($job);

        if (! is_dir($directory)) {
            return;
        }

        foreach (glob($directory.'/*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }

        @rmdir($directory);
    }

    private function pruneProfileJobs(): void
    {
        $root = $this->profileJobsRoot();

        if (! is_dir($root)) {
            return;
        }

        foreach (glob($root.'/*', GLOB_ONLYDIR) ?: [] as $directory) {
            $job = basename($directory);

            if (preg_match('/^[a-f0-9]{24}$/', $job) !== 1) {
                continue;
            }

            if (time() - (int) @filemtime($directory) > self::PROFILE_JOB_TTL) {
                $this->deleteProfileJob($job);
            }
        }
    }

    /**
     * Render the profile PDF, progressively applying tighter layouts until the
     * document uses at most the expected number of pages (one per asset).
     */
    private function renderProfilePdf(string $html, int $expectedPages): PdfDocument
    {
        $pdf = Pdf::loadHTML($html)->setPaper('a4', 'portrait');
        $pdf->render();

        if ($pdf->getDomPDF()->getCanvas()->get_page_count() <= $expectedPages) {
            return $pdf;
        }

        foreach (['compact-1', 'compact-2'] as $class) {
            $pdf = Pdf::loadHTML($this->wrapProfileBody($html, $class))->setPaper('a4', 'portrait');
            $pdf->render();

            if ($pdf->getDomPDF()->getCanvas()->get_page_count() <= $expectedPages) {
                return $pdf;
            }
        }

        return $pdf;
    }

    private function wrapProfileBody(string $html, string $class): string
    {
        $wrapped = preg_replace('/<body([^>]*)>/i', '<body$1><div class="'.$class.'">', $html, 1);

        if ($wrapped !== null) {
            $html = $wrapped;
        }

        $position = strripos($html, '</body>');

        if ($position !== false) {
            $html = substr($html, 0, $position).'</div>'.substr($html, $position);
        }

        return $html;
    }
}
