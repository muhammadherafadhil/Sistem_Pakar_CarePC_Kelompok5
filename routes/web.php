<?php

use App\Http\Controllers\DiagnosisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DiagnosisController::class, 'index'])->name('diagnosis.index');
Route::post('/diagnosis', [DiagnosisController::class, 'proses'])->name('diagnosis.proses');
Route::view('/tentang', 'tentang')->name('tentang');
