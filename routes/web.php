<?php
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;
Route::get('/', fn () => redirect()->route('trainings.index'));
Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
Route::post('/trainings', [TrainingController::class, 'store'])->name('trainings.store');
