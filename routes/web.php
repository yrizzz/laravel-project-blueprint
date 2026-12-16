<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Livewire\Auth\Login;
use App\Livewire\Equipment\Create;
use App\Livewire\Equipment\Edit;
use App\Livewire\Equipment\Index;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::livewire('/login', Login::class)->name('login');
});

Route::middleware('auth')->group(function (): void {
    Route::redirect('/', '/equipments');

    Route::post('/logout', LogoutController::class)->name('logout');

    Route::livewire('/equipments', Index::class)
        ->middleware('permission:equipment.view')
        ->name('equipments.index');

    Route::livewire('/equipments/create', Create::class)
        ->middleware('permission:equipment.create')
        ->name('equipments.create');

    Route::livewire('/equipments/{equipment}/edit', Edit::class)
        ->middleware('permission:equipment.update')
        ->name('equipments.edit');
});
