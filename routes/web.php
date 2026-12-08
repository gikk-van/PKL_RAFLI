<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UnsurController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\SurveyController;

// Authentication (2 Role: Admin & Petugas)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Public survey
Route::get('survei', [SurveyController::class, 'form'])->name('survey.form');
Route::post('survei', [SurveyController::class, 'submit'])->name('survey.submit');
Route::get('survei/thanks', [SurveyController::class, 'thanks'])->name('survey.thanks');

// ========================================================
// 1. PANEL ADMINISTRATOR (Khusus Role: admin)
// ========================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function(){
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('destination', \App\Http\Controllers\Admin\DestinationController::class);
    Route::resource('question', QuestionController::class);
    Route::resource('respondent', \App\Http\Controllers\Admin\RespondentController::class)->only(['index','show']);
    
    // Saran routes
    Route::get('saran/export/excel', [\App\Http\Controllers\Admin\SaranController::class, 'exportExcel'])->name('saran.export.excel');
    Route::get('saran/export/pdf', [\App\Http\Controllers\Admin\SaranController::class, 'exportPdf'])->name('saran.export.pdf');
    Route::resource('saran', \App\Http\Controllers\Admin\SaranController::class)->only(['index', 'show', 'destroy']);

    // Laporan SKM routes Admin
    Route::get('laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export/pdf', [\App\Http\Controllers\Admin\LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('laporan/export/excel', [\App\Http\Controllers\Admin\LaporanController::class, 'exportExcel'])->name('laporan.export.excel');

    // Unsur: halaman penuh + AJAX support
    Route::get('unsur', [UnsurController::class, 'index'])->name('unsur.index');
    Route::get('unsur/create', [UnsurController::class, 'create'])->name('unsur.create');
    Route::post('unsur', [UnsurController::class, 'store'])->name('unsur.store');
    Route::get('unsur/{unsur}', [UnsurController::class, 'show'])->name('unsur.show');
    Route::get('unsur/{unsur}/edit', [UnsurController::class, 'edit'])->name('unsur.edit');
    Route::put('unsur/{unsur}', [UnsurController::class, 'update'])->name('unsur.update');
    Route::delete('unsur/{unsur}', [UnsurController::class, 'destroy'])->name('unsur.destroy');
});

// ========================================================
// 2. PORTAL PETUGAS (Khusus Role: petugas, dapat diakses admin)
// ========================================================
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas,admin'])->group(function(){
    Route::get('/', [\App\Http\Controllers\Petugas\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('respondent', \App\Http\Controllers\Petugas\RespondentController::class)->only(['index','show']);
    
    // Saran routes Petugas
    Route::get('saran/export/excel', [\App\Http\Controllers\Petugas\SaranController::class, 'exportExcel'])->name('saran.export.excel');
    Route::get('saran/export/pdf', [\App\Http\Controllers\Petugas\SaranController::class, 'exportPdf'])->name('saran.export.pdf');
    Route::resource('saran', \App\Http\Controllers\Petugas\SaranController::class)->only(['index', 'show']);

    // Laporan SKM routes Petugas
    Route::get('laporan', [\App\Http\Controllers\Petugas\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export/pdf', [\App\Http\Controllers\Petugas\LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('laporan/export/excel', [\App\Http\Controllers\Petugas\LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
});
