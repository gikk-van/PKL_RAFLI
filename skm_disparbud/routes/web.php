<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UnsurController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\SurveyController;

// Authentication
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Password reset
Route::get('password/forgot', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/forgot', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [PasswordResetController::class, 'reset'])->name('password.update');

// Public survey
Route::get('survei', [SurveyController::class, 'form'])->name('survey.form');
Route::post('survei', [SurveyController::class, 'submit'])->name('survey.submit');
Route::get('survei/thanks', [SurveyController::class, 'thanks'])->name('survey.thanks');

// Admin area (protected)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function(){
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('unsur', UnsurController::class);
    Route::resource('question', QuestionController::class);
    Route::resource('destination', \App\Http\Controllers\Admin\DestinationController::class);
    Route::resource('respondent', \App\Http\Controllers\Admin\RespondentController::class)->only(['index','show']);
    
    // Saran routes
    Route::get('saran/export/excel', [\App\Http\Controllers\Admin\SaranController::class, 'exportExcel'])->name('saran.export.excel');
    Route::get('saran/export/pdf', [\App\Http\Controllers\Admin\SaranController::class, 'exportPdf'])->name('saran.export.pdf');
    Route::resource('saran', \App\Http\Controllers\Admin\SaranController::class)->only(['index', 'show', 'destroy']);
});
