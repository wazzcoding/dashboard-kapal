<?php

use App\Http\Controllers\ShipController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShipController::class, 'index']);
Route::post('/update-status/{id}', [ShipController::class, 'updateStatus']);
Route::get('/saldo', [App\Http\Controllers\ShipController::class, 'viewSaldo'])->name('saldo.index');
// Ganti rute receive-gmail tadi dengan rute form ini
Route::post('/ship/store-text', [ShipController::class, 'storeFromText'])->name('ships.store-text');
Route::post('/ship/clear-all', [ShipController::class, 'clearAll'])->name('ships.clear-all');
Route::post('/ship/update-checklist/{id}', [ShipController::class, 'updateChecklist']);

Route::post('/ship/update/{id}', [ShipController::class, 'update']);
Route::post('/ship/update-checklist/{id}', [ShipController::class, 'updateChecklist']);