<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\RespondentController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\DashboardController; // Tambahan wajib untuk Modul 8

Route::get('/', function () {
    return view('welcome');
});

// [PERBAIKAN]: Rute dashboard diarahkan ke DashboardController
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rute Publik untuk Kuesioner
Route::get('/kuesioner/kepentingan', [QuestionnaireController::class, 'importance'])->name('questionnaire.importance');
Route::post('/kuesioner/kepentingan', [QuestionnaireController::class, 'storeImportance'])->name('questionnaire.store_importance');

// Rute Publik untuk Kuesioner Penilaian Provider
Route::get('/kuesioner/penilaian', [QuestionnaireController::class, 'rating'])->name('questionnaire.rating');
Route::post('/kuesioner/penilaian', [QuestionnaireController::class, 'storeRating'])->name('questionnaire.store_rating');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rute Master Data SPK (Ditambah except show sesuai aturan awal)
    Route::resource('providers', ProviderController::class)->except('show');
    Route::resource('criteria', CriterionController::class)->except('show');
    
    // Rute Modul 2: Respondent
    Route::resource('respondents', RespondentController::class)->except('show');
    
    // Rute Modul 6: Hasil Perhitungan SAW
    Route::get('/perhitungan', [CalculationController::class, 'index'])->name('calculations.index');
});

require __DIR__.'/auth.php';