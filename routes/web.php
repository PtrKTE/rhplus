<?php

use App\Http\Controllers\CompanySwitchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['web', 'auth'])
    ->post('/admin/switch-company/{id}', CompanySwitchController::class)
    ->name('filament.switch-company');
