<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeramalanController;
use App\Http\Controllers\SurveyorController;
use App\Http\Controllers\UmkmImportController;
use App\Http\Controllers\WebGisController;
use Illuminate\Support\Facades\Route;

Route::get('/dev-login-surveyor', function () {
    Illuminate\Support\Facades\Auth::loginUsingId('usr-1204230083-1788166977');

    return redirect()->route('surveyor.dashboard');
});

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('surveyor.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:surveyor,magang,petugas,admin'])->prefix('surveyor')->name('surveyor.')->group(function () {
    Route::get('/dashboard', [SurveyorController::class, 'dashboard'])->name('dashboard');
    Route::get('/input-umkm', [SurveyorController::class, 'create'])->name('create');
    Route::post('/input-umkm', [SurveyorController::class, 'store'])->name('store');
    Route::get('/umkm/{umkm}', [SurveyorController::class, 'show'])->name('show');
    Route::get('/umkm/{umkm}/edit', [SurveyorController::class, 'edit'])->name('edit');
    Route::put('/umkm/{umkm}', [SurveyorController::class, 'update'])->name('update');
    Route::get('/peta-persebaran', [WebGisController::class, 'index'])->name('peta');
    Route::get('/peramalan-omset', [PeramalanController::class, 'index'])->name('peramalan');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-umkm', [AdminController::class, 'umkmList'])->name('umkm');
    Route::get('/data-umkm/{umkm}', [AdminController::class, 'show'])->name('umkm.show');
    Route::get('/data-umkm/{umkm}/edit', [AdminController::class, 'edit'])->name('umkm.edit');
    Route::put('/data-umkm/{umkm}', [AdminController::class, 'update'])->name('umkm.update');
    Route::get('/umkm', function () {
        return redirect()->route('admin.umkm');
    });
    Route::get('/laporan-progress/cetak', [AdminController::class, 'cetakLaporanSurveyor'])->name('cetak-laporan-surveyor');
    Route::get('/peta-persebaran', [WebGisController::class, 'index'])->name('peta');
    Route::get('/peta-umkm', [WebGisController::class, 'index']);
    Route::get('/api/peta-umkm', [WebGisController::class, 'data'])->name('peta.data');
    Route::get('/peramalan-omset', [PeramalanController::class, 'index'])->name('peramalan');
    Route::get('/impor-data', [UmkmImportController::class, 'create'])->name('import');
    Route::get('/import-umkm', [UmkmImportController::class, 'create']);
    Route::post('/impor-data', [UmkmImportController::class, 'store'])->name('import.store');
    Route::post('/import-umkm', [UmkmImportController::class, 'store']);
    Route::get('/impor-data/template', [UmkmImportController::class, 'downloadTemplate'])->name('import.template');
    Route::get('/import-umkm/template', [UmkmImportController::class, 'downloadTemplate']);
});

Route::get('/pendataan_umkm', function () {
    return redirect('/');
});
Route::get('/pendataan_umkm/{any}', function ($any) {
    return redirect('/'.$any);
})->where('any', '.*');
