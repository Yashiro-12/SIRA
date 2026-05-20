<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AreaController;
use App\Http\Controllers\API\RoleController;
use App\Http\Controllers\API\PermisoController;
use App\Http\Controllers\API\EtiquetaController;
use App\Http\Controllers\API\ExpedienteController;
use App\Http\Controllers\API\DocumentoController;
use App\Http\Controllers\API\DocumentoArchivoController;
use App\Http\Controllers\API\EntregaDocumentoController;
use App\Http\Controllers\API\MovimientoDocumentoController;
use App\Http\Controllers\API\LogSistemaController;
use App\Http\Controllers\API\DashboardController;

// =============================================
// RUTA DE CSRF (necesaria para autenticación)
// =============================================
Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
});

// =============================================
// RUTAS PROTEGIDAS (requieren autenticación)
// =============================================
Route::middleware('auth:sanctum')->group(function () {

    // =========================================
    // DASHBOARD
    // =========================================
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/estadisticas', [DashboardController::class, 'estadisticas']);

    // =========================================
    // ÁREAS
    // =========================================
    Route::apiResource('areas', AreaController::class);
    Route::get('areas-activas', [AreaController::class, 'listadoActivos']);

    // =========================================
    // ROLES
    // =========================================
    Route::apiResource('roles', RoleController::class);

    // =========================================
    // PERMISOS
    // =========================================
    Route::apiResource('permisos', PermisoController::class);
    Route::get('permisos-todos', [PermisoController::class, 'listadoTodos']);

    // =========================================
    // ETIQUETAS
    // =========================================
    Route::apiResource('etiquetas', EtiquetaController::class);
    Route::get('etiquetas-todas', [EtiquetaController::class, 'listadoTodos']);

    // =========================================
    // EXPEDIENTES
    // =========================================
    Route::apiResource('expedientes', ExpedienteController::class);
    Route::get('expedientes/buscar/{codigo}', [ExpedienteController::class, 'buscarPorCodigo']);
    Route::get('expedientes/{id}/documentos', [ExpedienteController::class, 'documentos']);

    // =========================================
    // DOCUMENTOS
    // =========================================
    Route::apiResource('documentos', DocumentoController::class);
    Route::get('mis-documentos', [DocumentoController::class, 'misDocumentos']);
    Route::post('documentos/buscar', [DocumentoController::class, 'buscar']);

    // =========================================
    // ARCHIVOS DE DOCUMENTOS (versiones)
    // =========================================
    Route::prefix('documentos/{documento_id}')->group(function () {
        Route::get('archivos', [DocumentoArchivoController::class, 'index']);
        Route::post('archivos', [DocumentoArchivoController::class, 'store']);
        Route::get('descargar', [DocumentoArchivoController::class, 'download']);
        Route::get('descargar/{version_id}', [DocumentoArchivoController::class, 'download']);
    });

    // =========================================
    // ENTREGAS (PRÉSTAMOS) DE DOCUMENTOS
    // =========================================
    Route::apiResource('entregas-documentos', EntregaDocumentoController::class);
    Route::put('entregas-documentos/{id}/devolver', [EntregaDocumentoController::class, 'devolver']);
    Route::get('prestamos-activos', [EntregaDocumentoController::class, 'prestamosActivos']);

    // =========================================
    // MOVIMIENTOS DE DOCUMENTOS (trazabilidad)
    // =========================================
    Route::get('documentos/{documento_id}/movimientos', [MovimientoDocumentoController::class, 'index']);
    Route::post('documentos/{documento_id}/movimientos', [MovimientoDocumentoController::class, 'store']);

    // =========================================
    // LOGS DEL SISTEMA (auditoría)
    // =========================================
    Route::get('logs', [LogSistemaController::class, 'index']);
    Route::get('logs/{id}', [LogSistemaController::class, 'show']);
    Route::get('logs/tabla/{tabla}/{registro_id}', [LogSistemaController::class, 'porTabla']);
    Route::get('logs/usuario/{user_id}', [LogSistemaController::class, 'porUsuario']);

});

// =============================================
// RUTAS DE PRUEBA (TEMPORALES)
// =============================================

// Ruta de prueba básica (sin autenticación)
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API funciona correctamente',
        'timestamp' => now()
    ]);
});

// Ruta para verificar autenticación
Route::get('/check-auth', function () {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->check() ? [
            'id' => auth()->id(),
            'name' => auth()->user()->name,
            'email' => auth()->user()->email
        ] : null,
        'message' => auth()->check() ? 'Usuario autenticado' : 'No autenticado'
    ]);
});

// Ruta para verificar todas las rutas API
Route::get('/routes', function () {
    $routes = [];
    foreach (Route::getRoutes() as $route) {
        if (str_starts_with($route->uri(), 'api/')) {
            $routes[] = [
                'method' => implode('|', $route->methods()),
                'uri' => $route->uri(),
                'name' => $route->getName()
            ];
        }
    }
    return response()->json($routes);
});