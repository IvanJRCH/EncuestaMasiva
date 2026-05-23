<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;
use App\Http\Controllers\ControladorAutenticar;
use App\Http\Controllers\ControladorVentanas;
use App\Http\Controllers\ControllerEncuenta;
use App\Http\Middleware\logueado;
use App\Http\Middleware\nologueado;
//use Auth;

Route::get('/', [ControladorVentanas::class, 'home']);
Route::post('/nuevaEncuesta', [ControllerEncuenta::class, 'ControllerEncuentaf']);

Route::middleware([nologueado::class])->group(function () {

    Route::get('/login', function () {
        return Inertia::render('Login',['csrf'=>csrf_token()]);
    })->name('login');

    Route::post('/login', [ControladorAutenticar::class, 'login']);
});

Route::middleware([logueado::class])->group(function () {

    Route::get('/dashboard', [ControladorVentanas::class, 'dashboard'])->name('dashboard');
    Route::get('/Metricas', [ControladorVentanas::class, 'Metricas'])->name('Metricas');
    Route::get('/Grafica', [ControllerEncuenta::class, 'Grafica']);

    Route::post('/logout', [ControladorAutenticar::class, 'logout']);
});
