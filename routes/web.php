<?php

use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\DynamicExcelReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/excel-report', [DynamicExcelReportController::class, 'index'])
    ->name('excel-report.index');

Route::post('/excel-report/upload', [DynamicExcelReportController::class, 'store'])
    ->name('excel-report.store');

Route::get('/excel-report/generate/{id}', [DynamicExcelReportController::class, 'generate'])
    ->name('excel-report.generate');

Route::delete('/excel-report/{id}', [DynamicExcelReportController::class, 'destroy'])
    ->name('excel-report.destroy');

Route::resource('chart-of-accounts', ChartOfAccountController::class)
    ->except('show');
