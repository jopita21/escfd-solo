<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\Admin\SubmissionManagementController;
use App\Http\Controllers\Admin\ReportController;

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

require __DIR__.'/auth.php';

// Rute untuk User/Masyarakat
Route::middleware(['auth', 'verified','role:user'])->group(function () {
    Route::get('/submission/create', [SubmissionController::class, 'create'])->name('submissions.create');
    Route::post('/submission', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/submission', [SubmissionController::class, 'index'])->name('submissions.index');
    // Rute untuk Download Surat Izin (Poin 8)
    Route::get('/submission/{submission}/download', [SubmissionController::class, 'downloadApproval'])->name('submissions.download');
    Route::get('/submission/{id}/print', [SubmissionController::class, 'printLetter'])
        ->name('user.submission.print');
});

// // Rute untuk Admin
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('submissions', SubmissionManagementController::class)->except(['create', 'store', 'destroy']);
Route::get('submissions/{id}/print', [SubmissionManagementController::class, 'print'])
        ->name('submissions.print');

    Route::resource('submissions', SubmissionManagementController::class);
});

// // Rute untuk Pimpinan (Jika ada approval Pimpinan)
Route::middleware(['auth', 'role:pimpinan'])->group(function () {
    Route::get('/pimpinan/download-laporan', [ReportController::class, 'downloadLaporan'])
         ->name('pimpinan.download.laporan');
});

// // ... dalam Route::middleware(['auth', 'verified', 'role:admin|pimpinan'])->prefix('admin')->name('admin.')->group(...)
Route::get('/reports/target', [ReportController::class, 'targetReport'])->name('reports.target');

// Rute untuk Admin
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Rute utama dashboard admin
    Route::get('/submissions', [SubmissionManagementController::class, 'index'])->name('submissions.index');

    // ... rute resource/edit lainnya
});
// Rute untuk Admin & Pimpinan (Laporan)
Route::middleware(['auth', 'verified', 'role:admin|pimpinan'])->prefix('admin')->name('admin.')->group(function () {
    // ... rute admin.submissions.index

    // Rute untuk laporan target Pimpinan/Admin
    Route::get('/reports/target', [ReportController::class, 'targetReport'])->name('reports.target');
});

// Pastikan bagian ini sudah ada di routes/web.php
Route::middleware(['auth', 'verified'])->group(function () {

    // Rute dashboard utama yang mengalihkan berdasarkan role
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('admin')) {
            // Admin diarahkan ke Manajemen Permohonan
            return redirect()->route('admin.submissions.index');
        }
        if (auth()->user()->hasRole('pimpinan')) {
            // Pimpinan diarahkan ke Laporan Target
            return redirect()->route('admin.reports.target');
        }
        // User (Masyarakat) diarahkan ke Daftar Permohonan mereka
        return redirect()->route('submissions.index');
    })->name('dashboard');

    // ... rute lainnya
    Route::get('/cek-saya', function () {
    $user = auth()->user();

    if (!$user) {
        return "Anda belum login!";
    }

    return response()->json([
        'nama' => $user->name,
        'email' => $user->email,
        'role_yang_terbaca_sistem' => $user->getRoleNames(), // Ini kuncinya
        'apakah_punya_role_admin' => $user->hasRole('admin'),
        'apakah_punya_role_user' => $user->hasRole('user'),
    ]);
});
});
