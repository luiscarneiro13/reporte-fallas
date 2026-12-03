<?php

use App\Http\Controllers\SuperAdmin\AssignRoleController;
use App\Http\Controllers\SuperAdmin\PermissionController;
use App\Http\Controllers\SuperAdmin\RoleController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\BranchController;

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

use Illuminate\Support\Facades\Artisan;


// Administrador de sucursal
// *************************************************************************************
use App\Http\Controllers\AdminBranch\MyBranchController as AdminBranchMyBranch;
use App\Http\Controllers\AdminBranch\BrandController as AdminBranchBrand;
use App\Http\Controllers\AdminBranch\ModelVehicleController as AdminBranchBrandVehicle;
use App\Http\Controllers\AdminBranch\TypeArticleController as AdminBranchTypeArticle;
use App\Http\Controllers\AdminBranch\SupplierController as AdminBranchSupplier;
use App\Http\Controllers\AdminBranch\ConfigurationController as AdminBranchConfiguration;
use App\Http\Controllers\AdminBranch\DailyRateController as AdminBranchDailyRate;
use App\Http\Controllers\AdminBranch\ServiceController as AdminBranchService;
use App\Http\Controllers\AdminBranch\AdministradoresController as AdminBranchAdministradores;
use App\Http\Controllers\AdminBranch\MethodPaymentController as AdminBranchMethodPayment;
use App\Http\Controllers\AdminBranch\OperatorController;
use App\Http\Controllers\AdminBranch\SupervisorController;
use App\Http\Controllers\PruebaController;
use App\Http\Controllers\V1\AdminBranch\CargoController;
use App\Http\Controllers\V1\AdminBranch\ContractTypeController;
use App\Http\Controllers\V1\AdminBranch\CustomerController;
use App\Http\Controllers\V1\AdminBranch\DivisionController;
use App\Http\Controllers\V1\AdminBranch\EmployeeController;
use App\Http\Controllers\V1\AdminBranch\EmployeeEmploymentPeriodController;
use App\Http\Controllers\V1\AdminBranch\EmployeeIncidentController;
use App\Http\Controllers\V1\AdminBranch\EquipmentController;
use App\Http\Controllers\V1\AdminBranch\EquipmentTypeController;
use App\Http\Controllers\V1\AdminBranch\ExecutorController;
use App\Http\Controllers\V1\AdminBranch\FaultController;
use App\Http\Controllers\V1\AdminBranch\FaultHistoryController;
use App\Http\Controllers\V1\AdminBranch\FaultStatusController;
use App\Http\Controllers\V1\AdminBranch\OwnerController;
use App\Http\Controllers\V1\AdminBranch\ProjectController;
use App\Http\Controllers\V1\AdminBranch\ServiceAreaController;
use App\Http\Controllers\V1\AdminBranch\SparePartStatusController;
use App\Http\Controllers\V1\AdminBranch\WellTestController;
use App\Mail\ReportarFallaEmail;
use App\Models\EquipmentType;
use Illuminate\Support\Facades\Mail;

// *************************************************************************************

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/clear-cache', function () {
    // 1. Borrar archivos físicos de caché de bootstrap/cache y vistas compiladas
    foreach (glob(base_path('bootstrap/cache/*.php')) ?: [] as $file) {
        @unlink($file);
    }
    foreach (glob(storage_path('framework/views/*.php')) ?: [] as $file) {
        @unlink($file);
    }

    // 2. Limpiar todas las cachés de Laravel (sin volver a ejecutar route:cache ni config:cache)
    try {
        Artisan::call('optimize:clear');
    } catch (\Throwable $e) {
        // Ignorar si algún driver falla; los archivos físicos ya fueron eliminados
    }

    // 3. Limpiar OPcache de PHP en el hosting compartido
    clearstatcache(true);
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }

    // 4. Ordenar al navegador que borre su propia caché del dominio
    return response('Caché del servidor, OPcache y caché del navegador eliminadas correctamente.')
        ->header('Clear-Site-Data', '"cache"')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
});


Route::get('/prueba/{id}', [PruebaController::class, 'index']);

Route::get('/login', [LoginController::class, 'create'])->name('login.create');

Route::get('/sitioweb', function () {
    return view('website.index');
});

Route::get('/privacidad', function () {
    return view('website.privacidad');
});

Route::get('/eliminar-cuenta', function () {
    return view('website.eliminar-cuenta');
});

Route::get('/sitioweb-v2', function () {
    return redirect()->away('https://servicioscasmar.com/web/', 302)
        ->header('Clear-Site-Data', '"cache"')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
});

Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::get('/logout', function () {
    return redirect(url('/'));
});

Route::get('/', function () {
    // return view('v2.website.index');
    return redirect()->away('https://servicioscasmar.com/web/', 302)
        ->header('Clear-Site-Data', '"cache"')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/roles', RoleController::class)->names('roles');
    Route::resource('/permissions', PermissionController::class)->names('permissions');
    Route::resource('/assign_role', AssignRoleController::class)->names('assign_role');
    Route::resource('/users', UserController::class)->names('users');
    Route::resource('/branches', BranchController::class)->names('branches');

    Route::prefix('admin-general')->group(function () {
        // Route::resource('/brands', AdminBrand::class)->names('admin.brands');
    });

    Route::prefix('admin-sucursal')->group(function () {
        Route::get('/configuracion', [AdminBranchConfiguration::class, 'edit'])->name('admin.sucursal.configuration.edit');
        Route::post('/configuracion', [AdminBranchConfiguration::class, 'update'])->name('admin.sucursal.configuration.update');
        Route::get('/daily-rate', [AdminBranchDailyRate::class, 'create'])->name('admin.sucursal.daily.rate.create');
        Route::post('/daily-rate', [AdminBranchDailyRate::class, 'store'])->name('admin.sucursal.daily.rate.store');


        Route::resource('/marcas', AdminBranchBrand::class)->names('admin.sucursal.brands');
        Route::resource('/modelosvehiculos', AdminBranchBrandVehicle::class)->names('admin.sucursal.models.vehicles');
        Route::resource('/tipos-articulos', AdminBranchTypeArticle::class)->names('admin.sucursal.type.articles');
        Route::resource('/proveedores', AdminBranchSupplier::class)->names('admin.sucursal.suppliers');
        Route::resource('/servicios', AdminBranchService::class)->names('admin.sucursal.services');
        Route::resource('/metodos-pago', AdminBranchMethodPayment::class)->names('admin.sucursal.method.payment');
    });

    Route::prefix('v1/admin')->group(function () {

        Route::get('/mi-sucursal/edit', [AdminBranchMyBranch::class, 'edit'])->name('admin.branch.my-branch');
        Route::put('/mi-sucursal/update/{id}', [AdminBranchMyBranch::class, 'update'])->name('admin.branch.my-branch.update');
        Route::resource('/operadores', OperatorController::class)->names('admin.sucursal.usuarios.operators');
        Route::resource('/supervisores', SupervisorController::class)->names('admin.sucursal.usuarios.supervisors');
        Route::resource('/administradores', AdminBranchAdministradores::class)->names('admin.sucursal.usuarios.administradores');

        Route::resource('/propietarios', OwnerController::class)->names('admin.sucursal.owners');
        Route::resource('/areas-de-servicio', ServiceAreaController::class)->names('admin.sucursal.service.areas');
        Route::resource('/divisiones', DivisionController::class)->names('admin.sucursal.divisions');
        Route::resource('/clientes', CustomerController::class)->names('admin.sucursal.customers');
        Route::resource('/proyectos', ProjectController::class)->names('admin.sucursal.projects');
        Route::resource('/equipos', EquipmentController::class)->names('admin.sucursal.equipment');
        Route::get('/equipos/fallas/{equipo}/imprimir', [EquipmentController::class, 'imp'])->name('equipos-fallas.imp');
        Route::resource('/status-fallas', FaultStatusController::class)->names('admin.sucursal.fault.statuses');
        Route::resource('/status-repuestos', SparePartStatusController::class)->names('admin.sucursal.spare.part.statuses');
        Route::get('/indicadores-empleados', [EmployeeController::class, 'indicators'])->name('admin.sucursal.employees.indicators');
        Route::resource('/empleados', EmployeeController::class)->names('admin.sucursal.employees');
        Route::get('/empleados/{employee}/incidencias', [EmployeeController::class, 'incidents'])->name('admin.sucursal.employees.incidents');
        Route::get('/empleados/{employee}/excel', [EmployeeController::class, 'exportData'])->name('admin.sucursal.employees.excel');
        Route::get('/empleados/{employee}/incidencias-excel', [EmployeeController::class, 'exportIncidents'])->name('admin.sucursal.employees.incidents.excel');
        Route::resource('/incidencias-empleados', EmployeeIncidentController::class)->names('admin.sucursal.employee.incidents');
        Route::resource('/periodos-empleados', EmployeeEmploymentPeriodController::class)->names('admin.sucursal.employee.periods')->except(['index', 'show']);
        Route::resource('/ejecutores', ExecutorController::class)->names('admin.sucursal.executors');
        Route::resource('/fallas', FaultController::class)->names('admin.sucursal.faults');
        Route::get('/fallas-imprimir', [FaultController::class, 'imp'])->name('faults.imp');
        Route::get('/fallas-excel', [FaultController::class, 'excel'])->name('faults.excel');
        Route::resource('/historico-fallas', FaultHistoryController::class)->names('admin.sucursal.fault.history');
        Route::resource('/tipo-equipo', EquipmentTypeController::class)->names('admin.sucursal.equipment.types');
        Route::resource('/tipos-contrato', ContractTypeController::class)->names('admin.sucursal.contract.types');
        Route::resource('/cargos', CargoController::class)->names('admin.sucursal.cargos');
        Route::get('/equipos-imprimir', [EquipmentController::class, 'impAll'])->name('equipment.impAll');
        Route::get('/equipos-excel', [EquipmentController::class, 'excel'])->name('equipment.excel');
        Route::get('/empleados-imprimir', [EmployeeController::class, 'impAll'])->name('employees.impAll');
        Route::get('/empleados-excel', [EmployeeController::class, 'excel'])->name('employees.excel');
        Route::resource('/prueba-pozos', WellTestController::class)->names('admin.sucursal.well-tests');
        Route::get('/prueba-pozos-excel', [WellTestController::class, 'export'])->name('well-tests.excel');
    });
});






// RUTA TEMPORAL PARA LIMPIAR CACHÉ DE SPATIE
Route::get('/limpiar-permisos-cache', function () {
    // Borra la caché específica de Spatie
    \Illuminate\Support\Facades\Artisan::call('cache:forget', ['key' => 'spatie.permission.cache']);
    // Opcional: limpia la configuración y la caché general
    // \Illuminate\Support\Facades\Artisan::call('config:clear');
    // \Illuminate\Support\Facades\Artisan::call('cache:clear');

    return "Caché de Spatie Permission eliminada con éxito.";
});
