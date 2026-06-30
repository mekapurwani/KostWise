<?php
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\TopsisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    $totalAlternatif = \App\Models\Alternatif::count();
    $totalKriteria   = \App\Models\Kriteria::count();
    return view('dashboard', compact('totalAlternatif', 'totalKriteria'));
})->name('dashboard');

Route::resource('alternatif', AlternatifController::class)->except(['show']);
Route::resource('kriteria', KriteriaController::class)->except(['show']);
Route::get('/topsis',         [TopsisController::class, 'index'])->name('topsis.index');
Route::post('/topsis/hitung', [TopsisController::class, 'hitung'])->name('topsis.hitung');
Route::post('/topsis/export-pdf',   [TopsisController::class, 'exportPdf'])->name('topsis.export-pdf');
Route::post('/topsis/export-excel', [TopsisController::class, 'exportExcel'])->name('topsis.export-excel');