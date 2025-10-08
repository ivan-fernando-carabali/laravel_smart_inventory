<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\OutputController;
use App\Http\Controllers\InternalLocationController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\DashboardController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Rutas públicas del backend sin autenticación.
| Perfectas para entorno de desarrollo o pruebas locales.
|--------------------------------------------------------------------------
*/

// ✅ Ruta de prueba simple
Route::get('/ping', function () {
    return response()->json(['message' => 'API funcionando correctamente 🚀']);
});

// ✅ Categorías
Route::apiResource('categories', CategoryController::class);

// ✅ Productos
Route::apiResource('products', ProductController::class);

// ✅ Inventarios
Route::apiResource('inventories', InventoryController::class);
Route::post('inventories/{id}/adjust', [InventoryController::class, 'adjustStock']);

// ✅ Almacenes
Route::apiResource('warehouses', WarehouseController::class);

// ✅ Proveedores
Route::apiResource('suppliers', SupplierController::class);

// ✅ Roles
Route::apiResource('roles', RoleController::class);

// ✅ Usuarios
Route::apiResource('users', UserController::class);
Route::post('users/{id}/change-password', [UserController::class, 'changePassword']);

// ✅ Entradas
Route::get('entries/summary', [EntryController::class, 'summary']);
Route::get('entries/form-data', [EntryController::class, 'formData']); // 👈 NUEVA RUTA para selects
Route::apiResource('entries', EntryController::class);

// ✅ Salidas
// ✅ Salidas
Route::get('outputs/summary', [OutputController::class, 'summary']);
Route::get('outputs/form-data', [OutputController::class, 'formData']); // Para poblar selects (productos y usuarios)
Route::apiResource('outputs', OutputController::class);

// ✅ Órdenes
Route::apiResource('orders', OrderController::class);

// ✅ Ubicaciones internas
Route::apiResource('internal-locations', InternalLocationController::class);


// ✅ Alertas
Route::apiResource('alerts', AlertController::class);
Route::patch('alerts/{id}/status', [AlertController::class, 'resolve']); // Resolver alerta

// 🔁 Revisar stock y generar alerta si aplica
Route::post('alerts/check/{inventory}', [AlertController::class, 'checkStockRoute']);

// 🧪 Ruta de prueba para ver alertas automáticas
Route::get('alerts/test/{inventory}', [AlertController::class, 'test']);

Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
