<?php

use App\Http\Controllers\ScholarshipApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('scholarships.index');
});

Route::resource('scholarships', ScholarshipApplicationController::class)
    ->parameters(['scholarships' => 'scholarship']);

Route::patch('scholarships/{scholarship}/status', [ScholarshipApplicationController::class, 'updateStatus'])
    ->name('scholarships.update-status');
