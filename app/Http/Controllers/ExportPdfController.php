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
