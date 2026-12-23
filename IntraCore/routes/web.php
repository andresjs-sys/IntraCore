<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Copacabana\CierresInHouseController;
use App\Http\Controllers\General\ConciliacionDianSiesaController;
use App\Http\Controllers\Mantenimiento\RequerimientoController;
use App\Http\Controllers\Produccion\SolicitudAprobacionController;
use App\Http\Controllers\Rh\TramitesController;
use App\Http\Controllers\Sistemas\PermissionController;
use App\Http\Controllers\Sistemas\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'create'])->name('login');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/copacabana/cierres-in-house', [CierresInHouseController::class, 'index'])->name('copacabana.cierres');
    Route::post('/copacabana/cierres-in-house', [CierresInHouseController::class, 'store'])->name('copacabana.cierres.store');
    Route::view('/produccion', 'produccion.index')->name('produccion');
    Route::get('/produccion/aprobaciones', [SolicitudAprobacionController::class, 'index'])->name('produccion.aprobaciones');
    Route::patch('/produccion/aprobaciones/{solicitud}/aprobar', [SolicitudAprobacionController::class, 'approve'])->name('produccion.aprobaciones.approve');
    Route::patch('/produccion/aprobaciones/{solicitud}/rechazar', [SolicitudAprobacionController::class, 'reject'])->name('produccion.aprobaciones.reject');
    Route::view('/rh', 'rh.index')->name('rh');
    Route::get('/rh/tramites', [TramitesController::class, 'index'])->name('rh.tramites');
    Route::patch('/rh/tramites/{solicitud}/validar', [TramitesController::class, 'approve'])->name('rh.tramites.approve');
    Route::patch('/rh/tramites/{solicitud}/devolver', [TramitesController::class, 'reject'])->name('rh.tramites.reject');
    Route::view('/general', 'general.subida_turnos')->name('general');
    Route::view('/general/subida_turnos', 'general.subida_turnos')->name('general.subida_turnos');
    Route::view('/contabilidad', 'contabilidad.index')->name('contabilidad');
    Route::get('/contabilidad/cruce_fac_dian', [ConciliacionDianSiesaController::class, 'index'])->name('contabilidad.cruce_fac_dian');
    Route::post('/contabilidad/cruce_fac_dian', [ConciliacionDianSiesaController::class, 'store'])->name('contabilidad.cruce_fac_dian.store');
    Route::get('/mantenimiento/subida_requerimientos', [RequerimientoController::class, 'create'])->name('mantenimiento.subida_requerimientos');
    Route::post('/mantenimiento/subida_requerimientos', [RequerimientoController::class, 'store'])->name('mantenimiento.subida_requerimientos.store');

    Route::group([], function () {
        Route::get('/sistemas/permisos', [PermissionController::class, 'index'])->name('sistemas.permisos');
        Route::post('/sistemas/permisos/{usuario}', [PermissionController::class, 'update'])->name('sistemas.permisos.update');
        Route::get('/sistemas/usuarios', [UserController::class, 'index'])->name('sistemas.usuarios');
        Route::post('/sistemas/usuarios', [UserController::class, 'store'])->name('sistemas.usuarios.store');
    });
});
