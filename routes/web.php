<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportesController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Auth/Login');
});

// ✅ Login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// ✅ Registro
Route::get('/Register', function () {
    return Inertia::render('Auth/Register');
});

// Dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    //  Reportes (una sola ruta, controlador decide vista)
    Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');
    Route::post('/reportes', [ReportesController::class, 'store'])->name('reportes.store');
    Route::post('/reportes/{id}/completar', [ReportesController::class, 'completar'])->name('reportes.completar');

    // Categorías
    Route::get('/categorias_view',function (){
        return Inertia::render('Reportes/Categorias');
    })->name('categorias_view');
    Route::post('/categorias_view',[CategoriasController::class,'store'])->name('categorias.store');
    Route::get('/categorias', [CategoriasController::class, 'index'])->name('categorias.index');
    Route::get('/categorias/{categoria',[CategoriasController::class,'show'])->name('categoria.show');
    Route::put('/categorias/{categoria}',[CategoriasController::class,'update'])->name('categoria.update');

    // Perfiles Plotter
    Route::get('/perfiles_view',function (){
        return Inertia::render('Reportes/Perfil');
    })->name('perfiles_view');
    Route::post('/perfiles_view',[PerfilController::class,'store'])->name('perfiles.store');
    Route::get('/perfiles', [PerfilController::class, 'index'])->name('perfiles.index');
    Route::get('/perfiles/{perfiles}',[PerfilController::class,'show'])->name('perfiles.show');
    Route::put('/perfiles/{perfiles}',[PerfilController::class,'update'])->name('perfiles.update');



    // Planes
    Route::get('/plan', [PlanController::class, 'index'])->name('plan.index');
    Route::post('/plan/importar', [PlanController::class, 'importarExcel'])->name('plan.importar');

    //  Buscar plan
    Route::get('/buscar-plan', [ReportesController::class, 'buscarPlan'])->name('reportes.buscarPlan');

    //  Dashboard data
    Route::get('/dashboard-data', [DashboardController::class, 'getData'])->name('dashboard.data');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // guardar en Storage
    Route::post('/save-selection', [ReportesController::class, 'saveSelection']);
});

require __DIR__.'/auth.php';
