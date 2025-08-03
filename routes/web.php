<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SymptomController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\ConsultationController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('consultation');
});

// Consultation Routes
Route::get('/consultation', [ConsultationController::class, 'index'])->name('consultation');
Route::post('/diagnose', [ConsultationController::class, 'diagnose'])->name('diagnose');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('symptoms.index');
    })->name('admin.dashboard');

    Route::resource('symptoms', SymptomController::class);
    Route::resource('rules', RuleController::class);
});

// Auth Routes
Auth::routes();

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
