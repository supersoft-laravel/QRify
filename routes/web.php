<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QRController;

Route::get('/', [QRController::class, 'index'])->name('qr.index');
Route::post('/generate', [QRController::class, 'generate'])->name('qr.generate');
Route::post('/download-pdf', [QRController::class, 'downloadPdf'])->name('qr.download.pdf');
