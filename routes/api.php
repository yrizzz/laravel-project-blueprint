<?php

use App\Http\Controllers\EquipmentApiController;
use Illuminate\Support\Facades\Route;

/*
 * These routes are registered in bootstrap/app.php with the "/api" prefix inside the
 * "web" middleware group, so the browser session authenticates the request.
 */
Route::middleware(['auth', 'permission:equipment.view'])->group(function (): void {
    Route::get('/equipments', [EquipmentApiController::class, 'index'])->name('api.equipments.index');
});
