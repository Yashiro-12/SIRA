<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// =============================================
// RUTAS DE SIRA - REPOSITORIO DE DOCUMENTOS
// =============================================

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Documentos
    Route::get('/documentos', function () {
        return Inertia::render('Documentos/Index');
    })->name('documentos.index');
    
    Route::get('/documentos/create', function () {
        return Inertia::render('Documentos/Create');
    })->name('documentos.create');
    
    Route::get('/documentos/{id}', function ($id) {
        return Inertia::render('Documentos/Show', ['id' => $id]);
    })->name('documentos.show');
    
    // Expedientes
    Route::get('/expedientes', function () {
        return Inertia::render('Expedientes/Index');
    })->name('expedientes.index');
    
    // Áreas
    Route::get('/areas', function () {
        return Inertia::render('Areas/Index');
    })->name('areas.index');
    
    // Usuarios
    Route::get('/usuarios', function () {
        return Inertia::render('Usuarios/Index');
    })->name('usuarios.index');
    
    // Préstamos
    Route::get('/prestamos', function () {
        return Inertia::render('Prestamos/Index');
    })->name('prestamos.index');
    
    // Trazabilidad
    Route::get('/movimientos', function () {
        return Inertia::render('Movimientos/Index');
    })->name('movimientos.index');
    
    // Etiquetas
    Route::get('/etiquetas', function () {
        return Inertia::render('Etiquetas/Index');
    })->name('etiquetas.index');
    
    // Logs
    Route::get('/logs', function () {
        return Inertia::render('Logs/Index');
    })->name('logs.index');
    
    // Reportes
    Route::get('/reportes', function () {
        return Inertia::render('Reportes/Index');
    })->name('reportes.index');
    
    // Configuración
    Route::get('/configuracion', function () {
        return Inertia::render('Configuracion/Index');
    })->name('configuracion.index');
    
    
    // Roles y Permisos
    Route::get('/roles-permisos', function () {
        return Inertia::render('RolesPermisos/Index');
    })->name('roles-permisos.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';