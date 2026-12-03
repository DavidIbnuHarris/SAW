<?php

use App\Http\Controllers\CalculationController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\RespondentController;
use App\Http\Controllers\UserPortalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    if ($user = $request->user()) {
        if (($user->role ?? 'admin') === 'user') {
            return redirect()->route('user.home');
        }

        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

// Rute Kuesioner SAW & Hasil Individual
Route::get('/kuesioner', [QuestionnaireController::class, 'index'])->name('questionnaire.index');
Route::post('/kuesioner', [QuestionnaireController::class, 'store'])->name('questionnaire.store');
Route::get('/kuesioner/hasil/{respondent}', [QuestionnaireController::class, 'result'])->name('questionnaire.result');

// Rute Portal Akun User (role:user)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/portal-user', [UserPortalController::class, 'index'])->name('user.home');
    Route::get('/portal-user/jawaban-sebelumnya', [UserPortalController::class, 'previousAnswer'])->name('user.previous_answer');
});

// Rute Dashboard & Manajemen Admin (role:admin)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('providers', ProviderController::class)->except('show');
    Route::resource('criteria', CriterionController::class)->except('show');

    Route::post('/respondents/sync', [RespondentController::class, 'sync'])->name('respondents.sync');
    Route::resource('respondents', RespondentController::class)->only(['index', 'destroy']);

    Route::get('/perhitungan', [CalculationController::class, 'index'])->name('calculations.index');
});

require __DIR__.'/auth.php';