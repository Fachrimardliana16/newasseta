<?php

use App\Http\Controllers\AssetBarcodeController;
use App\Http\Controllers\AssetDisposalDocumentController;
use App\Http\Controllers\AssetDocumentController;
use App\Http\Controllers\AssetInventoryReportController;
use App\Http\Controllers\AssetPhotoController;
use App\Http\Controllers\AssetPurchasePhotoController;
use App\Http\Controllers\AssetRequestDocumentController;
use App\Http\Controllers\AtkBarcodeController;
use App\Http\Controllers\AtkUsagePhotoController;
use App\Http\Controllers\ObReportPhotoController;
use App\Http\Controllers\ExportPdfController;
use App\Http\Controllers\Fuel\FuelReportController;
use App\Http\Controllers\Fuel\FuelSpjDocumentController;
use App\Http\Controllers\Fuel\FuelVehicleImportTemplateController;
use App\Http\Controllers\MaintenanceInvoiceController;
use App\Http\Controllers\MutationDocumentController;
use App\Http\Controllers\PettyCash\PettyCashReportController;
use App\Http\Controllers\PettyCash\PettyCashSpjDocumentController;
use App\Http\Controllers\PasswordConfirmationController;
use App\Http\Controllers\PublicAgendaController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\ReportVerificationController;
use App\Http\Middleware\EnsureAdminAccess;
use App\Http\Middleware\EnsureAppAuthenticated;
use App\Http\Middleware\EnsureTwoFactorVerified;
use App\Livewire\Admin\ActivityLogsIndex;
use App\Livewire\Admin\CabangUnitsIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\DepartmentsIndex;
use App\Livewire\Admin\EmployeeForm;
use App\Livewire\Admin\EmployeesIndex;
use App\Livewire\Admin\ExceptionsIndex;
use App\Livewire\Admin\GeneralSettingsPage;
use App\Livewire\Admin\InternalFormsSettingsPage;
use App\Livewire\Admin\MailSettingsPage;
use App\Livewire\Admin\PositionsIndex;
use App\Livewire\Admin\RoleForm;
use App\Livewire\Admin\RolesIndex;
use App\Livewire\Admin\SubDepartmentsIndex;
use App\Livewire\Admin\UserForm;
use App\Livewire\Admin\UsersIndex;
use App\Livewire\Agenda\AgendaForm;
use App\Livewire\Agenda\AgendaIndex;
use App\Livewire\Assets\AssetForm;
use App\Livewire\Assets\AssetIndex;
use App\Livewire\Assets\AssetMapIndex;
use App\Livewire\Assets\AssetShow;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\TwoFactorChallenge;
use App\Livewire\Auth\TwoFactorSetup;
use App\Livewire\Auth\VerifyEmailNotice;
use App\Livewire\Dashboard;
use App\Livewire\Employees\EmployeeDirectory;
use App\Livewire\Fuel\ArchivedTransactionsIndex;
use App\Livewire\Fuel\BalanceForm;
use App\Livewire\Fuel\BalanceShow;
use App\Livewire\Fuel\BalancesIndex;
use App\Livewire\Fuel\CompanySettingsPage;
use App\Livewire\Fuel\MasterFuelsIndex;
use App\Livewire\Fuel\MasterFuelTypesIndex;
use App\Livewire\Fuel\MasterVehicleTypesIndex;
use App\Livewire\Fuel\SignaturesIndex;
use App\Livewire\Fuel\TransactionForm;
use App\Livewire\Fuel\TransactionShow;
use App\Livewire\Fuel\TransactionsIndex;
use App\Livewire\Fuel\VehicleForm;
use App\Livewire\Fuel\VehicleShow;
use App\Livewire\Fuel\VehiclesIndex;
use App\Livewire\Internal\AtkUsageForm;
use App\Livewire\Internal\FacilityComplaintForm;
use App\Livewire\ManualBook;
use App\Livewire\TechnicalDocumentation;
use App\Livewire\MasterData\AssetCategoryFieldsIndex;
use App\Livewire\MasterData\MasterCategoriesIndex;
use App\Livewire\MasterData\MasterConditionsIndex;
use App\Livewire\MasterData\MasterLocationsIndex;
use App\Livewire\MasterData\MasterStatusesIndex;
use App\Livewire\MasterData\MasterSubLocationsIndex;
use App\Livewire\MasterData\MasterTaxTypesIndex;
use App\Livewire\Operations\AtkItemsIndex;
use App\Livewire\Operations\AtkRestockIndex;
use App\Livewire\Operations\FacilityComplaintIndex;
use App\Livewire\Operations\ObReportsIndex;
use App\Livewire\PettyCash\ArchivedExpensesIndex as PettyCashArchivedExpensesIndex;
use App\Livewire\PettyCash\DepositForm as PettyCashDepositForm;
use App\Livewire\PettyCash\DepositsIndex as PettyCashDepositsIndex;
use App\Livewire\PettyCash\ExpenseForm as PettyCashExpenseForm;
use App\Livewire\PettyCash\ExpenseShow as PettyCashExpenseShow;
use App\Livewire\PettyCash\ExpensesIndex as PettyCashExpensesIndex;
use App\Livewire\PettyCash\MasterCategoriesIndex as PettyCashCategoriesIndex;
use App\Livewire\Profile;
use App\Livewire\Purchases\PurchaseProcess;
use App\Livewire\Records\AssetDisposalForm;
use App\Livewire\Records\AssetDisposalsIndex;
use App\Livewire\Records\AssetMaintenanceForm;
use App\Livewire\Records\AssetMaintenancesIndex;
use App\Livewire\Records\AssetMonitoringForm;
use App\Livewire\Records\AssetMonitoringsIndex;
use App\Livewire\Records\AssetMutationForm;
use App\Livewire\Records\AssetMutationsIndex;
use App\Livewire\Records\AssetPurchasesIndex;
use App\Livewire\Records\AssetRequestForm;
use App\Livewire\Records\AssetRequestShow;
use App\Livewire\Records\AssetRequestsIndex;
use App\Livewire\Records\AssetTaxesIndex;
use App\Livewire\Records\AssetTaxForm;
use App\Livewire\Records\MonitoringScanner;
use App\Livewire\Records\RequestApproval;
use App\Livewire\Records\TaxPayForm;
use App\Livewire\UserActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'app.dashboard' : 'app.login');
})->name('home');

// Fallback for public-disk files when the /storage symlink is unavailable.
// Only inert file types are served, and the path is confined to the public
// disk root so it cannot be used to read arbitrary files.
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || str_starts_with($path, '/'), 404);

    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    abort_unless(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'], true), 404);

    return $disk->response($path, null, [
        'Cache-Control' => 'private, max-age=86400',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->where('path', '.*')->middleware(EnsureAppAuthenticated::class)->name('storage.fallback');

// Public report verification. New documents use a short code; the signed route
// stays available for documents generated before the short-code format.
Route::get('/v/{code}', [ReportVerificationController::class, 'showByCode'])
    ->where('code', '[A-Za-z0-9]{12}')
    ->middleware('throttle:60,1')
    ->name('reports.verify.code');

Route::get('/verifikasi-laporan', [ReportVerificationController::class, 'show'])
    ->middleware('signed')
    ->name('reports.verify');

// Public agenda share link. The token is a random 64-character secret; the
// public page only exposes agenda details, never completion proof or assignees.
Route::get('/agenda/{token}', PublicAgendaController::class)
    ->where('token', '[A-Za-z0-9]{64}')
    ->middleware('throttle:60,1')
    ->name('agenda.public');

// Internal employee forms. The 64-character path token is the only access
// gate; rotate it from the admin settings page if the link leaks.
Route::get('/internal/pengaduan/{token}', FacilityComplaintForm::class)
    ->where('token', '[A-Za-z0-9]{64}')
    ->middleware(['throttle:60,1', 'internal.form:complaint'])
    ->name('internal.complaints.show');

Route::get('/internal/atk/{token}', AtkUsageForm::class)
    ->where('token', '[A-Za-z0-9]{64}')
    ->middleware(['throttle:60,1', 'internal.form:atk'])
    ->name('internal.atk.show');

// Asset Routes
Route::middleware(['auth'])->group(function () {
    // Print barcode/QR stiker
    Route::get('/asset/{id}/print-barcode', [AssetBarcodeController::class, 'printBarcode'])
        ->name('asset.print-barcode');

    // Print barcode massal
    Route::match(['get', 'post'], '/asset/print-barcode-bulk', [AssetBarcodeController::class, 'printBarcodeBulk'])
        ->name('asset.print-barcode-bulk');
    Route::match(['get', 'post'], '/asset/print-barcode-png-zip', [AssetBarcodeController::class, 'downloadBarcodePngZip'])
        ->name('asset.print-barcode-png-zip');
    Route::post('/asset/print-barcode-png-zip/start', [AssetBarcodeController::class, 'startBarcodePngZipJob'])
        ->name('asset.print-barcode-png-zip.start');
    Route::post('/asset/print-barcode-png-zip/{job}/process', [AssetBarcodeController::class, 'processBarcodePngZipJob'])
        ->where('job', '[a-f0-9]{24}')
        ->name('asset.print-barcode-png-zip.process');
    Route::get('/asset/print-barcode-png-zip/{job}/download', [AssetBarcodeController::class, 'downloadBarcodePngZipJob'])
        ->where('job', '[a-f0-9]{24}')
        ->name('asset.print-barcode-png-zip.download');

    // Print Purchase Invoice
    Route::get('/purchase/invoice/{record}', [PurchaseInvoiceController::class, 'printInvoice'])
        ->name('purchase.invoice');

    // Print Mutation Serah Terima Document
    Route::get('/assets/cetak-serah-terima/{id}', [MutationDocumentController::class, 'cetakSerahTerima'])
        ->name('assets.cetak-serah-terima');

    // Print Asset Disposal SK Document
    Route::get('/disposal/cetak-sk/{id}', [AssetDisposalDocumentController::class, 'cetakSKPenghapusan'])
        ->name('disposal.cetak-sk');

    // Print Maintenance Invoice/Kwitansi
    Route::get('/maintenance/invoice/{id}', [MaintenanceInvoiceController::class, 'printInvoice'])
        ->name('maintenance.invoice');
    Route::get('/maintenance/invoice/{id}/download', [MaintenanceInvoiceController::class, 'downloadInvoice'])
        ->name('maintenance.invoice.download');

    // Export PDF Routes
    Route::get('/export/asset-requests', [ExportPdfController::class, 'assetRequests'])
        ->name('export.asset-requests');
    Route::get('/export/asset-purchase', [ExportPdfController::class, 'assetPurchase'])
        ->name('export.asset-purchase');
    Route::get('/export/asset', [ExportPdfController::class, 'asset'])
        ->name('export.asset');
    Route::get('/export/asset-monitoring', [ExportPdfController::class, 'assetMonitoring'])
        ->name('export.asset-monitoring');
    Route::get('/export/asset-mutation', [ExportPdfController::class, 'assetMutation'])
        ->name('export.asset-mutation');
    Route::get('/export/asset-maintenance', [ExportPdfController::class, 'assetMaintenance'])
        ->name('export.asset-maintenance');
    Route::get('/export/asset-disposal', [ExportPdfController::class, 'assetDisposal'])
        ->name('export.asset-disposal');
    Route::get('/export/asset-tax', [ExportPdfController::class, 'assetTax'])
        ->name('export.asset-tax');
    Route::get('/export/asset-profile/{id}', [ExportPdfController::class, 'assetProfile'])
        ->name('export.asset-profile');
    Route::match(['get', 'post'], '/export/asset-profile-bulk', [ExportPdfController::class, 'assetProfileBulk'])
        ->name('export.asset-profile-bulk');
    Route::post('/export/asset-profile-bulk/start', [ExportPdfController::class, 'startAssetProfileBulkJob'])
        ->name('export.asset-profile-bulk.start');
    Route::post('/export/asset-profile-bulk/{job}/process', [ExportPdfController::class, 'processAssetProfileBulkJob'])
        ->where('job', '[a-f0-9]{24}')
        ->name('export.asset-profile-bulk.process');
    Route::get('/export/asset-profile-bulk/{job}/download', [ExportPdfController::class, 'downloadAssetProfileBulkJob'])
        ->where('job', '[a-f0-9]{24}')
        ->name('export.asset-profile-bulk.download');
    Route::get('/export/progress', [ExportPdfController::class, 'progress'])
        ->name('export.progress');

    Route::get('/export/activity-log', [ExportPdfController::class, 'activityLog'])
        ->name('export.activity-log');

    Route::get('/export/atk-pickups', [ExportPdfController::class, 'atkPickups'])
        ->name('export.atk-pickups');
    Route::get('/export/atk-stock', [ExportPdfController::class, 'atkStock'])
        ->name('export.atk-stock');
    Route::get('/export/atk-stock-in', [ExportPdfController::class, 'atkStockIn'])
        ->name('export.atk-stock-in');
});

// QR Code Scan Route - redirect ke monitoring (dengan login required)
Route::get('/asset/scan/{id}', [AssetBarcodeController::class, 'scanRedirect'])
    ->middleware(['auth', 'throttle:60,1'])
    ->name('asset.scan');

// Account verification is handled by a Super Admin in the admin panel. Signed
// email links can no longer activate an account on their own.
Route::get('/email/verify/{id}/{hash}', function (Request $request, string $id, string $hash) {
    $user = User::query()->findOrFail($id);

    abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

    return redirect()
        ->route(Auth::check() ? 'app.dashboard' : 'app.login')
        ->with('status', 'Verifikasi akun dilakukan oleh Super Admin. Hubungi admin bila akun Anda belum aktif.');
})->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

Route::get('/app/email/verify', VerifyEmailNotice::class)
    ->middleware(EnsureAppAuthenticated::class)
    ->name('verification.notice');

Route::post('/email/verification-notification', function () {
    return back()->with('status', 'Verifikasi akun dilakukan oleh Super Admin. Hubungi admin bila akun Anda belum aktif.');
})->middleware([EnsureAppAuthenticated::class, 'throttle:6,1'])->name('verification.send');

/*
|--------------------------------------------------------------------------
| New Blade + Livewire UI (/app and /app/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('app')->group(function () {
    Route::get('forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::prefix('app')->name('app.')->group(function () {
    Route::get('login', Login::class)->name('login');
    Route::get('register', Register::class)->name('register');
    Route::get('two-factor-challenge', TwoFactorChallenge::class)
        ->middleware('throttle:30,1')
        ->name('two-factor.challenge');

    Route::get('two-factor-setup', TwoFactorSetup::class)
        ->middleware([EnsureAppAuthenticated::class, 'verified', 'auth.session'])
        ->name('two-factor.setup');

    Route::post('logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('app.login');
    })->middleware(EnsureAppAuthenticated::class)->name('logout');

    Route::middleware([EnsureAppAuthenticated::class, 'verified', 'auth.session', EnsureTwoFactorVerified::class])->group(function () {
        Route::post('confirm-password', [PasswordConfirmationController::class, 'confirm'])
            ->middleware('throttle:20,1')
            ->name('password.confirm');

        Route::get('/', Dashboard::class)->name('dashboard');
        Route::get('profile', Profile::class)->name('profile');
        Route::get('activity-log', UserActivityLog::class)->name('activity-log');
        Route::get('manual', ManualBook::class)->name('manual');
        Route::get('technical-documentation', TechnicalDocumentation::class)->name('technical-documentation');

        Route::get('employees', EmployeeDirectory::class)->middleware('can:view_any_employee')->name('employees.index');

        Route::get('agenda', AgendaIndex::class)->middleware('can:view_any_agenda')->name('agenda.index');
        Route::get('agenda/create', AgendaForm::class)->middleware('can:create_agenda')->name('agenda.create');
        Route::get('agenda/{agenda}/edit', AgendaForm::class)->middleware('can:update_agenda')->name('agenda.edit');

        Route::get('ob-reports', ObReportsIndex::class)->middleware('can:view_any_facility_care')->name('ob-reports');
        Route::get('ob-reports/{report}/photo', ObReportPhotoController::class)->middleware('can:view_any_facility_care')->name('ob-reports.photo');
        Route::get('facility-complaints', FacilityComplaintIndex::class)->middleware('can:view_any_facility_care')->name('facility-complaints');
        Route::get('atk', AtkItemsIndex::class)->middleware('can:view_any_atk')->name('atk');
        Route::match(['get', 'post'], 'atk/qr-bulk', AtkBarcodeController::class)->middleware('can:view_any_atk')->name('atk.qr-bulk');
        Route::get('atk/stock', AtkRestockIndex::class)->middleware('can:view_any_atk')->name('atk.stock');
        Route::redirect('atk/restock', '/app/atk/stock')->middleware('can:view_any_atk')->name('atk.restock.legacy');
        Route::get('atk/usage/{movement}/photo', AtkUsagePhotoController::class)->middleware('can:view_any_atk')->name('atk.usage-photo');

        Route::get('assets', AssetIndex::class)->middleware('can:view_any_asset')->name('assets.index');
        Route::get('assets/inventory', AssetInventoryReportController::class)->middleware('can:view_any_asset')->name('assets.inventory');
        Route::get('assets/map', AssetMapIndex::class)->middleware('can:view_any_asset')->name('assets.map');
        Route::get('assets/create', AssetForm::class)->middleware('can:create_asset')->name('assets.create');
        Route::get('assets/{asset}/edit', AssetForm::class)->middleware('can:update_asset')->name('assets.edit');
        Route::get('assets/{asset}/photo', AssetPhotoController::class)->middleware('can:view_asset')->name('assets.photo');
        Route::get('assets/{asset}/documents/{document}', [AssetDocumentController::class, 'show'])->middleware('can:view_asset')->name('assets.documents.download');
        Route::get('assets/{asset}', AssetShow::class)->middleware('can:view_asset')->name('assets.show');

        Route::prefix('fuel')->name('fuel.')->group(function () {
            Route::get('/', fn () => redirect()->route('app.dashboard', ['tab' => 'bbm']))
                ->middleware('can:view_any_fuel')
                ->name('dashboard');

            Route::get('balances', BalancesIndex::class)->middleware('can:view_any_fuel::balance')->name('balances.index');
            Route::get('balances/create', BalanceForm::class)->middleware('can:create_fuel::balance')->name('balances.create');
            Route::get('balances/{balance}/edit', BalanceForm::class)->middleware('can:update_fuel::balance')->name('balances.edit');
            Route::get('balances/{balance}', BalanceShow::class)->middleware('can:view_fuel::balance')->name('balances.show');

            Route::get('transactions', TransactionsIndex::class)->middleware('can:view_fuel_transactions')->name('transactions.index');
            Route::get('transactions/archive', ArchivedTransactionsIndex::class)->middleware('can:view_any_fuel::transaction')->name('transactions.archive');
            Route::get('transactions/create', TransactionForm::class)->middleware('can:create_fuel::transaction')->name('transactions.create');
            Route::get('transactions/{transaction}/edit', TransactionForm::class)->middleware('can:update_fuel::transaction')->name('transactions.edit');
            Route::get('transactions/{transaction}/spj/{type}', [FuelSpjDocumentController::class, 'show'])->middleware('can:view_fuel::transaction')->name('transactions.spj-document');
            Route::get('transactions/{transaction}', TransactionShow::class)->middleware('can:view_fuel::transaction')->name('transactions.show');

            Route::get('vehicles', VehiclesIndex::class)->middleware('can:view_any_fuel::vehicle')->name('vehicles.index');
            Route::get('vehicles/create', VehicleForm::class)->middleware('can:create_fuel::vehicle')->name('vehicles.create');
            Route::get('vehicles/import-template', FuelVehicleImportTemplateController::class)->middleware('can:view_any_fuel::vehicle')->name('vehicles.import-template');
            Route::get('vehicles/{vehicle}/edit', VehicleForm::class)->middleware('can:update_fuel::vehicle')->name('vehicles.edit');
            Route::get('vehicles/{vehicle}', VehicleShow::class)->middleware('can:view_fuel::vehicle')->name('vehicles.show');

            Route::get('settings', CompanySettingsPage::class)->middleware('can:view_any_fuel::company')->name('settings');
            Route::get('signatures', SignaturesIndex::class)->middleware('can:view_any_fuel::signature')->name('signatures.index');

            Route::prefix('master')->name('master.')->group(function () {
                Route::get('vehicle-types', MasterVehicleTypesIndex::class)->middleware('can:view_any_fuel::vehicle::type')->name('vehicle-types');
                Route::get('fuel-types', MasterFuelTypesIndex::class)->middleware('can:view_any_fuel::type')->name('fuel-types');
                Route::get('fuels', MasterFuelsIndex::class)->middleware('can:view_any_fuel')->name('fuels');
            });

            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('transactions', [FuelReportController::class, 'transactions'])->middleware('can:view_any_fuel::transaction')->name('transactions');
                Route::get('cash-book', [FuelReportController::class, 'cashBook'])->middleware('can:view_any_fuel::transaction')->name('cash-book');
                Route::get('balances', [FuelReportController::class, 'balances'])->middleware('can:view_any_fuel::balance')->name('balances');
                Route::get('balance-summary', [FuelReportController::class, 'balanceSummary'])->middleware('can:view_any_fuel::balance')->name('balance-summary');
                Route::get('transactions/{transaction}/pdf', [FuelReportController::class, 'transactionDetail'])->middleware('can:view_fuel::transaction')->name('transaction-detail');
                Route::get('vehicles/{vehicle}/pdf', [FuelReportController::class, 'vehicleTransactions'])->middleware('can:view_fuel::vehicle')->name('vehicle-transactions');
                Route::get('balances/{balance}/letter', [FuelReportController::class, 'fuelRequestLetter'])->middleware('can:view_fuel::balance')->name('fuel-request-letter');
            });
        });

        Route::prefix('petty-cash')->name('petty-cash.')->group(function () {
            Route::get('/', fn () => redirect()->route('app.dashboard', ['tab' => 'kas-kecil']))
                ->middleware('can:view_any_petty_cash')
                ->name('dashboard');

            Route::get('deposits', PettyCashDepositsIndex::class)->middleware('can:view_any_petty_cash::deposit')->name('deposits.index');
            Route::get('deposits/create', PettyCashDepositForm::class)->middleware('can:create_petty_cash::deposit')->name('deposits.create');
            Route::get('deposits/{deposit}/edit', PettyCashDepositForm::class)->middleware('can:update_petty_cash::deposit')->name('deposits.edit');
            Route::get('deposits/{deposit}/letter', [PettyCashReportController::class, 'depositRequestLetter'])->middleware('can:view_petty_cash::deposit')->name('deposits.letter');

            Route::get('expenses', PettyCashExpensesIndex::class)->middleware('can:view_petty_cash_expenses')->name('expenses.index');
            Route::get('expenses/archive', PettyCashArchivedExpensesIndex::class)->middleware('can:view_any_petty_cash::expense')->name('expenses.archive');
            Route::get('expenses/create', PettyCashExpenseForm::class)->middleware('can:create_petty_cash::expense')->name('expenses.create');
            Route::get('expenses/{expense}/edit', PettyCashExpenseForm::class)->middleware('can:update_petty_cash::expense')->name('expenses.edit');
            Route::get('expenses/{expense}', PettyCashExpenseShow::class)->middleware('can:view_petty_cash::expense')->name('expenses.show');
            Route::get('expenses/{expense}/spj/{type}', [PettyCashSpjDocumentController::class, 'show'])->middleware('can:view_petty_cash::expense')->name('expenses.spj-document');

            Route::get('spj', fn () => redirect()->route('app.petty-cash.expenses.index', ['status' => 'bon']))
                ->middleware('can:verify_petty_cash::expense')
                ->name('spj.index');

            Route::get('categories', PettyCashCategoriesIndex::class)->middleware('can:view_any_petty_cash::category')->name('categories');

            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('cash-book', [PettyCashReportController::class, 'cashBook'])->middleware('can:view_any_petty_cash')->name('cash-book');
                Route::get('deposits', [PettyCashReportController::class, 'deposits'])->middleware('can:view_any_petty_cash::deposit')->name('deposits');
                Route::get('expenses', [PettyCashReportController::class, 'expenses'])->middleware('can:view_any_petty_cash::expense')->name('expenses');
                Route::get('expenses/{expense}/pdf', [PettyCashReportController::class, 'expenseDetail'])->middleware('can:view_petty_cash::expense')->name('expense-detail');
            });
        });

        Route::get('requests', AssetRequestsIndex::class)->middleware('can:view_any_asset::requests')->name('requests.index');
        Route::get('requests/create', AssetRequestForm::class)->middleware('can:create_asset::requests')->name('requests.create');
        Route::get('requests/{assetRequest}', AssetRequestShow::class)->middleware('can:view_asset::requests')->name('requests.show');
        Route::get('requests/{assetRequest}/document', AssetRequestDocumentController::class)->middleware('can:view_asset::requests')->name('requests.document');
        Route::get('requests/{assetRequest}/approve', RequestApproval::class)->middleware('can:approve_asset::requests')->name('requests.approve');
        Route::get('requests/{record}/edit', AssetRequestForm::class)->middleware('can:update_asset::requests')->name('requests.edit');
        Route::get('purchases', AssetPurchasesIndex::class)->middleware('can:view_any_asset::purchase')->name('purchases.index');
        Route::get('purchases/{purchase}/photo', AssetPurchasePhotoController::class)->middleware('can:view_asset::purchase')->name('purchases.photo');
        Route::get('purchases/{request}/process', PurchaseProcess::class)->middleware('can:create_asset::purchase')->name('purchases.process');

        Route::get('mutations', AssetMutationsIndex::class)->middleware('can:view_any_asset::mutation')->name('mutations.index');
        Route::get('mutations/create', AssetMutationForm::class)->middleware('can:create_asset::mutation')->name('mutations.create');
        Route::get('mutations/{record}/edit', AssetMutationForm::class)->middleware('can:update_asset::mutation')->name('mutations.edit');

        Route::get('monitorings', AssetMonitoringsIndex::class)->middleware('can:view_any_asset::monitoring')->name('monitorings.index');
        Route::get('monitorings/scan', MonitoringScanner::class)->middleware('can:create_asset::monitoring')->name('monitorings.scan');
        Route::get('monitorings/create', AssetMonitoringForm::class)->middleware('can:create_asset::monitoring')->name('monitorings.create');
        Route::get('monitorings/{record}/edit', AssetMonitoringForm::class)->middleware('can:update_asset::monitoring')->name('monitorings.edit');

        Route::get('maintenances', AssetMaintenancesIndex::class)->middleware('can:view_any_asset::maintenance')->name('maintenances.index');
        Route::get('maintenances/create', AssetMaintenanceForm::class)->middleware('can:create_asset::maintenance')->name('maintenances.create');
        Route::get('maintenances/{record}/edit', AssetMaintenanceForm::class)->middleware('can:update_asset::maintenance')->name('maintenances.edit');

        Route::get('disposals', AssetDisposalsIndex::class)->middleware('can:view_any_asset::disposal')->name('disposals.index');
        Route::get('disposals/create', AssetDisposalForm::class)->middleware('can:create_asset::disposal')->name('disposals.create');
        Route::get('disposals/{record}/edit', AssetDisposalForm::class)->middleware('can:update_asset::disposal')->name('disposals.edit');

        Route::get('taxes', AssetTaxesIndex::class)->middleware('can:view_any_asset::tax')->name('taxes.index');
        Route::get('taxes/create', AssetTaxForm::class)->middleware('can:create_asset::tax')->name('taxes.create');
        Route::get('taxes/{record}/edit', AssetTaxForm::class)->middleware('can:update_asset::tax')->name('taxes.edit');
        Route::get('taxes/{tax}/pay', TaxPayForm::class)->middleware('can:update_asset::tax')->name('taxes.pay');

        Route::prefix('master')->name('master.')->group(function () {
            Route::get('categories', MasterCategoriesIndex::class)->middleware('can:view_any_master::assets::category')->name('categories');
            Route::get('categories/fields', AssetCategoryFieldsIndex::class)->middleware('can:view_any_master::assets::category')->name('categories.fields');
            Route::get('conditions', MasterConditionsIndex::class)->middleware('can:view_any_master::assets::condition')->name('conditions');
            Route::get('statuses', MasterStatusesIndex::class)->middleware('can:view_any_master::assets::status')->name('statuses');
            Route::get('locations', MasterLocationsIndex::class)->middleware('can:view_any_master::assets::location')->name('locations');
            Route::get('sub-locations', MasterSubLocationsIndex::class)->middleware('can:view_any_master::assets::sub::location')->name('sub-locations');
            Route::get('tax-types', MasterTaxTypesIndex::class)->middleware('can:view_any_master::tax::type')->name('tax-types');
        });

        Route::prefix('admin')->name('admin.')->middleware(EnsureAdminAccess::class)->group(function () {
            Route::get('/', AdminDashboard::class)->name('dashboard');

            Route::get('users', UsersIndex::class)->middleware('can:view_any_user')->name('users.index');
            Route::get('users/create', UserForm::class)->middleware('can:create_user')->name('users.create');
            Route::get('users/{user}/edit', UserForm::class)->middleware('can:update_user')->name('users.edit');

            Route::get('roles', RolesIndex::class)->middleware('can:view_any_shield::role')->name('roles.index');
            Route::get('roles/create', RoleForm::class)->middleware('can:create_shield::role')->name('roles.create');
            Route::get('roles/{role}/edit', RoleForm::class)->middleware('can:update_shield::role')->name('roles.edit');

            Route::get('employees', EmployeesIndex::class)->middleware('can:view_any_employee')->name('employees.index');
            Route::get('employees/create', EmployeeForm::class)->middleware('can:create_employee')->name('employees.create');
            Route::get('employees/{employee}/edit', EmployeeForm::class)->middleware('can:update_employee')->name('employees.edit');

            Route::get('departments', DepartmentsIndex::class)->middleware('can:view_any_master::departments')->name('departments.index');
            Route::get('sub-departments', SubDepartmentsIndex::class)->middleware('can:view_any_master::sub::departments')->name('sub-departments.index');
            Route::get('positions', PositionsIndex::class)->middleware('can:view_any_master::employee::position')->name('positions.index');
            Route::get('cabang-units', CabangUnitsIndex::class)->middleware('can:view_any_master::cabang::unit')->name('cabang-units.index');

            Route::get('settings/general', GeneralSettingsPage::class)->middleware('can:page_ManageGeneral')->name('settings.general');
            Route::get('settings/internal-forms', InternalFormsSettingsPage::class)->middleware('can:page_ManageGeneral')->name('settings.internal-forms');
            Route::get('settings/mail', MailSettingsPage::class)->middleware('can:page_ManageMail')->name('settings.mail');
            Route::get('activity-logs', ActivityLogsIndex::class)->middleware('can:view_any_activity')->name('activity-logs.index');
            Route::get('exceptions', ExceptionsIndex::class)->middleware('can:view_any_exception')->name('exceptions.index');
        });
    });
});
