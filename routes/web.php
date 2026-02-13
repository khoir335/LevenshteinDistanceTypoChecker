<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;  // Tambahkan baris ini
Route::get('/dashboard', [SubmissionController::class, 'dashboard'])->name('dashboard');
Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
Route::post('/submissions/bulk', [SubmissionController::class, 'bulkStore'])->name('submissions.bulk');

Route::get('/', function () {
    return view('welcome');
});
