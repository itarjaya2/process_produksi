<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Produksi\DeptProduksi\ActivityLogController;
use App\Http\Controllers\Produksi\DeptProduksi\ExportController;
use App\Http\Controllers\Produksi\DeptProduksi\SpreadsheetController;
use App\Http\Controllers\Hrd\KaryawanController;
use App\Http\Controllers\Hrd\KaryawanstaffController;
use App\Http\Controllers\Hrd\DepartemenController;
use App\Http\Controllers\Hrd\TrainingController;
use App\Http\Controllers\Hrd\OnboardingController;
use App\Http\Controllers\Hrd\OffboardingController;
use App\Http\Controllers\Hrd\AssetController;
use App\Http\Controllers\Hrd\LemburstaffmanagerController\LemburmanagerController;
use App\Http\Controllers\Hrd\LemburstaffmanagerController\LemburstaffmanagerController;
use App\Http\Controllers\Hrd\Kadept\KaryawankadeptController;
use App\Http\Controllers\Hrd\LemburkadeptController\LemburkadeptController;
use App\Http\Controllers\Hrd\Kadept\KaryawanstaffkadeptController;
use App\Http\Controllers\Hrd\LemburkadeptController\LemburstaffkadeptController;
use App\Http\Controllers\Hrd\LemburControllerdept\LemburController;
use App\Http\Controllers\Hrd\LemburControllerdept\LemburstaffController;
use App\Http\Controllers\Hrd\Newlembur\NewlemburController;
use App\Http\Controllers\Hrd\Newlemburstaff\NewlemburstaffController;
use App\Http\Controllers\Hrd\LemburActivityLogController;
use App\Http\Controllers\Hrd\TimeOffController;
use App\Models\Karyawanstaff;
use Illuminate\Http\Request;
    // use App\Http\Controllers\Hrd\Dept\KaryawanstaffController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// manager
Route::middleware(['auth', 'roles:manager'])->group(function () {
    Route::resource('/staffspl', LemburstaffmanagerController::class);
    Route::resource('/splnonstaff', LemburmanagerController::class);
    // Route::resource('/staffmgr', KaryawanstaffmanagerController::class);
    // Route::resource('/mgrkaryawan', KaryawanmanagerController::class);
});

// dept
Route::middleware(['auth', 'roles:manager'])->group(function () {
    Route::get('/approvesplnonstaff', [LemburController::class, 'indexapprove']);
    Route::get('/revisisplnonstaff', [LemburController::class, 'indexrevisi']);
    Route::get('/declinedsplnonstaff', [LemburController::class, 'indexdeclined']);
    Route::get('/approvesplnonstaff', [LemburController::class, 'indexapprove']);
    Route::resource('splstaff', LemburstaffController::class);
    Route::resource('lembur', LemburController::class);
    // Route::resource('karyawan', KaryawanController::class);
    // Route::resource('staff', KaryawanstaffController::class);
    Route::get('/listlemburhrd', [LemburstaffController::class, 'index1']);
    Route::get('/nonstaffspl', [LemburController::class, 'index1']);
    Route::get('/get-karyawan/{kodekar}', [LemburController::class, 'getdatakaryawan']);

    // baru
    Route::put('/nonstaffspl/update-status/{id}', [LemburController::class, 'updateStatusdepthrd'])->name('updateStatusdepthrd');
    Route::resource('lembur', LemburController::class);
    Route::get('/nonstaffspl', [LemburController::class, 'index1']);
    Route::get('/get-karyawanstaff/{kodekar}', [LemburstaffController::class, 'getdatakaryawan']);
    Route::resource('splstaff', LemburstaffController::class);
    Route::get('/listlemburhrd', [LemburstaffController::class, 'index1']);
    });

// kadept
Route::middleware(['auth', 'roles:manager'])->group(function () {
    Route::resource('/kadeptsplstaff', LemburstaffkadeptController::class);
    
    Route::resource('/lemburkadept', LemburkadeptController::class);
    Route::get('/approvespl', [LemburkadeptController::class, 'indexapprove']);
    Route::get('/splkadeptnonstaff', [LemburkadeptController::class, 'index1']);
    
    Route::get('/staffsplstaff', [LemburstaffkadeptController::class, 'index1']);
    Route::get('/splstaffapprove', [LemburstaffkadeptController::class, 'indexapprove']);
    Route::put('/lemburstaffkadept/update-status/{id}', [LemburstaffkadeptController::class, 'updateStatusstaffkadept'])->name('updateStatusstaffkadept');
    Route::put('/lemburkadept/update-status/{id}', [LemburkadeptController::class, 'updateStatuskadept'])->name('updateStatusKadept');
    });

// new lembur non staff (header - detail)
// Seluruh modul lembur membutuhkan login; hak aksi per role dicek di dalam controller.
Route::middleware('auth')->group(function () {
    Route::get('/lembur-activity-logs', [LemburActivityLogController::class, 'index'])
        ->name('lembur-activity-logs.index');

    Route::get('/newlembur/export', [NewlemburController::class, 'export'])
        ->name('newlembur.export');
    Route::post('/newlembur/bulk-approve', [NewlemburController::class, 'bulkApprove'])
        ->name('newlembur.bulk-approve');
    Route::resource('newlembur', NewlemburController::class)->except(['destroy']);
    Route::put('/newlembur/{id}/status', [NewlemburController::class, 'updateStatus'])
        ->name('newlembur.status');

    // new lembur staff (header - detail)
    Route::get('/newlemburstaff/export', [NewlemburstaffController::class, 'export'])
        ->name('newlemburstaff.export');
    Route::post('/newlemburstaff/bulk-approve', [NewlemburstaffController::class, 'bulkApprove'])
        ->name('newlemburstaff.bulk-approve');
    Route::resource('newlemburstaff', NewlemburstaffController::class)->except(['destroy']);
    Route::put('/newlemburstaff/{id}/status', [NewlemburstaffController::class, 'updateStatus'])
        ->name('newlemburstaff.status');
});

Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
Route::post('/onboarding/tasks', [OnboardingController::class, 'storeTask'])->name('onboarding.tasks.store');
Route::put('/onboarding/tasks/{onboardingTask}', [OnboardingController::class, 'updateTask'])->name('onboarding.tasks.update');
Route::patch('/onboarding/tasks/{onboardingTask}/toggle', [OnboardingController::class, 'toggleTask'])->name('onboarding.tasks.toggle');
Route::get('/offboarding', [OffboardingController::class, 'index'])->name('offboarding.index');
Route::post('/offboarding/tasks', [OffboardingController::class, 'storeTask'])->name('offboarding.tasks.store');
Route::put('/offboarding/tasks/{offboardingTask}', [OffboardingController::class, 'updateTask'])->name('offboarding.tasks.update');
Route::patch('/offboarding/tasks/{offboardingTask}/toggle', [OffboardingController::class, 'toggleTask'])->name('offboarding.tasks.toggle');

Route::resource('training', TrainingController::class);
    // ->only(['index', 'show', 'store', 'update', 'destroy']);
// Route::get('/training', [TrainingController::class, 'index'])->name('training.index');
// Route::get('/training/{training}', [TrainingController::class, 'show'])->name('training.show');
// Route::post('/training', [TrainingController::class, 'store'])->name('training.store');
// Route::put('/training/{training}', [TrainingController::class, 'update'])->name('training.update');
// Route::delete('/training/{training}', [TrainingController::class, 'destroy'])->name('training.destroy');


Route::resource('departemen', DepartemenController::class);
    // ->only(['index', 'store', 'update', 'destroy']);
// Route::get('/departemen', [DepartemenController::class, 'index'])->name('departemen.index');
// Route::post('/departemen', [DepartemenController::class, 'store'])->name('departemen.store');
// Route::put('/departemen/{departemen}', [DepartemenController::class, 'update'])->name('departemen.update');
// Route::delete('/departemen/{departemen}', [DepartemenController::class, 'destroy'])->name('departemen.destroy');

Route::resource('asset', AssetController::class);
    // ->only(['index', 'store', 'update']);
// Route::get('/asset', [AssetController::class, 'index'])->name('asset.index');
// Route::post('/asset', [AssetController::class, 'store'])->name('asset.store');
// Route::put('/asset/{asset}', [AssetController::class, 'update'])->name('asset.update');


Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
Route::get('/karyawan/export', [KaryawanController::class, 'export'])->name('karyawan.export');
Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
Route::get('/karyawan/{id}', [KaryawanController::class, 'show'])->name('karyawan.show');
Route::get('/karyawan/{karyawan}/contract-document', [KaryawanController::class, 'contractDocument'])
    ->middleware('auth')
    ->name('karyawan.contract-document');
Route::post('/karyawan/{karyawan}/facilities', [KaryawanController::class, 'storeFacility'])
    ->name('karyawan.facilities.store');
Route::put('/karyawan/{karyawan}/training-participants/{trainingParticipant}', [KaryawanController::class, 'updateTrainingParticipant'])
    ->name('karyawan.training-participants.update');
Route::post('/karyawan/{karyawan}/onboarding', [OnboardingController::class, 'assignToKaryawan'])
    ->name('onboarding.karyawan.assign');
Route::patch('/karyawan/{karyawan}/onboarding/statuses', [OnboardingController::class, 'updateKaryawanStatuses'])
    ->name('onboarding.karyawan.statuses');
Route::patch('/onboarding/karyawan/{karyawan}/approve', [OnboardingController::class, 'approveKaryawan'])
    ->name('onboarding.karyawan.approve');
Route::post('/karyawan/{karyawan}/offboarding', [OffboardingController::class, 'startKaryawan'])
    ->name('offboarding.karyawan.start');
Route::post('/karyawan/{karyawan}/offboarding/tasks', [OffboardingController::class, 'assignToKaryawan'])
    ->name('offboarding.karyawan.assign');
Route::patch('/karyawan/{karyawan}/offboarding/statuses', [OffboardingController::class, 'updateKaryawanStatuses'])
    ->name('offboarding.karyawan.statuses');
Route::patch('/offboarding/karyawan/{karyawan}/approve', [OffboardingController::class, 'approveKaryawan'])
    ->name('offboarding.karyawan.approve');
Route::get('/karyawan/{id}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
Route::put('/karyawan/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');

Route::get('/staffmgr', fn () => redirect()->route('staff.index'))->name('staff.legacy-index');
Route::post('/staffmgr', [KaryawanstaffController::class, 'store'])->name('staff.legacy-store');

Route::prefix('staff')->group(function () {
    Route::get('/', [KaryawanstaffController::class, 'index'])->name('staff.index');
    Route::get('/export', [KaryawanstaffController::class, 'export'])->name('staff.export');
    Route::post('/', [KaryawanstaffController::class, 'store'])->name('staff.store');
    Route::get('/{id}', [KaryawanstaffController::class, 'show'])->name('staff.show');
    Route::get('/{karyawanstaff}/contract-document', [KaryawanstaffController::class, 'contractDocument'])
        ->middleware('auth')
        ->name('staff.contract-document');
    Route::post('/{karyawanstaff}/facilities', [KaryawanstaffController::class, 'storeFacility'])
        ->name('staff.facilities.store');
    Route::put('/{karyawanstaff}/training-participants/{trainingParticipant}', [KaryawanstaffController::class, 'updateTrainingParticipant'])
        ->name('staff.training-participants.update');
    Route::post('/{karyawanstaff}/onboarding', [OnboardingController::class, 'assignToStaff'])
        ->name('onboarding.staff.assign');
    Route::patch('/{karyawanstaff}/onboarding/statuses', [OnboardingController::class, 'updateStaffStatuses'])
        ->name('onboarding.staff.statuses');
    Route::patch('/{karyawanstaff}/onboarding/approve', [OnboardingController::class, 'approveStaff'])
        ->name('onboarding.staff.approve');
    Route::post('/{karyawanstaff}/offboarding', [OffboardingController::class, 'start'])
        ->name('offboarding.staff.start');
    Route::post('/{karyawanstaff}/offboarding/tasks', [OffboardingController::class, 'assignToStaff'])
        ->name('offboarding.staff.assign');
    Route::patch('/{karyawanstaff}/offboarding/statuses', [OffboardingController::class, 'updateStaffStatuses'])
        ->name('offboarding.staff.statuses');
    Route::patch('/{karyawanstaff}/offboarding/approve', [OffboardingController::class, 'approve'])
        ->name('offboarding.staff.approve');
    Route::get('/{id}/edit', [KaryawanstaffController::class, 'edit'])->name('staff.edit');
    Route::put('/{id}', [KaryawanstaffController::class, 'update'])->name('staff.update');
});

Route::get('/staffmgr/export', fn (Request $request) => redirect()->route('staff.export', $request->query()))
    ->name('staff.legacy-export');
Route::get('/staffmgr/{karyawanstaff}/contract-document', fn (Karyawanstaff $karyawanstaff) => redirect()->route('staff.contract-document', $karyawanstaff))
    ->name('staff.legacy-contract-document');
Route::get('/staffmgr/{id}/edit', fn ($id) => redirect()->route('staff.edit', $id))
    ->whereNumber('id')
    ->name('staff.legacy-edit');
Route::get('/staffmgr/{id}', fn ($id) => redirect()->route('staff.show', $id))
    ->whereNumber('id')
    ->name('staff.legacy-show');


// route produksi
Route::get('/get-job-spreadsheet/{id}', [SpreadsheetController::class, 'getJob']);
Route::get('/spreadsheet', [SpreadsheetController::class, 'index'])->name('spreadsheet.index');
Route::post('/spreadsheet', [SpreadsheetController::class, 'store'])->name('spreadsheet.store');
Route::get('/proses-produksi', [SpreadsheetController::class, 'indexGrid'])->name('proses-produksi.indexdata');
Route::get('/proses-produksi/grid', [SpreadsheetController::class, 'indexGrid'])->name('proses-produksi.grid');
Route::get('/proses-produksi.grid', [SpreadsheetController::class, 'indexGrid'])->name('proses-produksi.grid.legacy');
Route::get('/proses-produksi/grid-data', [SpreadsheetController::class, 'gridData'])->name('proses-produksi.grid-data');
Route::get('/proses-produksi/search-suggestions', [SpreadsheetController::class, 'searchSuggestions'])->name('proses-produksi.search-suggestions');
Route::get('/proses-produksi/job/{job_id}', [SpreadsheetController::class, 'report'])->name('proses-produksi.rangkuman');
Route::match(['post', 'patch'], '/proses-produksi/inline-update', [SpreadsheetController::class, 'inlineUpdate'])->name('proses-produksi.inline-update');
Route::get('/get-job-data/{job_id}', [SpreadsheetController::class, 'getJobData']);
Route::put('/proses-produksi/{id}', [SpreadsheetController::class, 'update'])->name('proses-produksi.update');
Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
Route::get('/activity-logs/proses/{proses_produksi_id}', [ActivityLogController::class, 'showByProses'])->name('activity-logs.show-by-proses');
Route::get('/export/production-summary', [ExportController::class, 'exportProductionSummary'])->name('export.production-summary');
Route::get('/export/production-mutasi', [ExportController::class, 'exportProductionMutasi'])->name('export.production-mutasi');
Route::get('/export/production-mutasi-filter', [ExportController::class, 'exportProductionMutasiFiltered'])->name('export.production-mutasi-filter');
Route::get('/export/production-filter', [ExportController::class, 'exportProductionMutasiFiltered'])->name('export.production-filter');
Route::get('/export/production-array', [ExportController::class, 'exportProductionArray'])->name('export.production-array');
Route::post('/proses-produksi/bulk-destroy', [SpreadsheetController::class, 'bulkDestroy'])->name('proses-produksi.bulk-destroy');
Route::delete('/proses-produksi/{id}', [SpreadsheetController::class, 'destroy'])->name('proses-produksi.destroy');


Route::middleware('auth')->group(function () {
    Route::get('/timeoff/export', [TimeOffController::class, 'export'])
        ->name('timeoff.export');
    Route::post('/timeoff/bulk-approve', [TimeOffController::class, 'bulkApprove'])
        ->name('timeoff.bulk-approve');
    Route::get('/timeoff/{timeoff}/print', [TimeOffController::class, 'print'])
        ->name('timeoff.print');
    Route::get('/timeoff/{timeoff}/proof', [TimeOffController::class, 'proof'])
        ->name('timeoff.proof');
    Route::put('/timeoff/{timeoff}/status', [TimeOffController::class, 'updateStatus'])
        ->name('timeoff.status');
    Route::resource('timeoff', TimeOffController::class)->only(['index', 'store', 'update']);
});



require __DIR__.'/auth.php';
