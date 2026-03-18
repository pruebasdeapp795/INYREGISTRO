<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BaseInyGridController;

Route::get('/', function () {
    return view('welcome');
});

// Base Iny Data Grid Routes
Route::get('/base-iny-grid', [BaseInyGridController::class, 'grid'])->name('base_iny.grid');
Route::get('/api/base-iny', [BaseInyGridController::class, 'index']);
Route::post('/api/base-iny', [BaseInyGridController::class, 'store']);
Route::put('/api/base-iny/{id}', [BaseInyGridController::class, 'update']);
Route::delete('/api/base-iny/{id}', [BaseInyGridController::class, 'destroy']);

// Production Report Routes
use App\Http\Controllers\ProduccionRegistroController;
Route::get('/produccion-reporte', function () {
    return view('produccion_reporte');
})->name('produccion.reporte');

Route::get('/api/produccion-form-data', [ProduccionRegistroController::class, 'getFormData']);
Route::get('/api/find-base-iny/{cod_molde}', [ProduccionRegistroController::class, 'findBaseIny']);
Route::apiResource('/api/produccion-registros', ProduccionRegistroController::class);

// Listas Management & Modelo CRUD
use App\Http\Controllers\ListaController;
Route::get('/configuracion-listas', function () {
    return view('configuracion_listas');
})->name('listas.config');
Route::apiResource('/api/listas', ListaController::class);

// Dashboard & Visualizations
use App\Http\Controllers\DashboardController;
Route::prefix('dashboard')->group(function () {
    Route::get('/datos', [DashboardController::class, 'datos'])->name('dashboard.datos');
    Route::get('/estatus-turno', [DashboardController::class, 'estatusTurno'])->name('dashboard.estatus_turno');
    Route::get('/registros', [DashboardController::class, 'registros'])->name('dashboard.registros');
});

Route::get('/api/dashboard/estatus-turno', [DashboardController::class, 'getEstatusTurnoData']);
Route::get('/api/dashboard/registros', [DashboardController::class, 'getRegistrosData']);
