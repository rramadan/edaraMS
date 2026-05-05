<?php

use Illuminate\support\facades\route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| here is where you can register web routes for your application. these
| routes are loaded by the routeServiceProvider within a group which
| contains the "web" middleware group. now create something great!
|
*/


use App\Http\Controllers\VehicleController;

Route::prefix('vehicles')->group(function () {
    Route::get('/', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::get('/{vehicle}/expenses', [VehicleController::class, 'expenses'])->name('vehicles.expenses');
});

Route::prefix('drivers')->group(function () {
    Route::get('/', [DriverController::class, 'index'])->name('drivers.index');
    Route::get('/create', [DriverController::class, 'create'])->name('drivers.create');
    Route::post('/', [DriverController::class, 'store'])->name('drivers.store');
    Route::get('/{driver}', [DriverController::class, 'show'])->name('drivers.show');
    Route::get('/{driver}/edit', [DriverController::class, 'edit'])->name('drivers.edit');
    Route::put('/{driver}', [DriverController::class, 'update'])->name('drivers.update');
    Route::delete('/{driver}', [DriverController::class, 'destroy'])->name('drivers.destroy');
    Route::get('/{driver}/alerts', [DriverController::class, 'alerts'])->name('drivers.alerts');
});

Route::prefix('trips')->group(function () {
    Route::get('/', [TripController::class, 'index'])->name('trips.index');
    Route::get('/create', [TripController::class, 'create'])->name('trips.create');
    Route::post('/', [TripController::class, 'store'])->name('trips.store');
    Route::get('/{trip}', [TripController::class, 'show'])->name('trips.show');
    Route::get('/{trip}/edit', [TripController::class, 'edit'])->name('trips.edit');
    Route::put('/{trip}', [TripController::class, 'update'])->name('trips.update');
    Route::delete('/{trip}', [TripController::class, 'destroy'])->name('trips.destroy');
    
    // Custody routes
    Route::post('/{trip}/custody', [TripController::class, 'addCustody'])->name('trips.add-custody');
    Route::post('/{trip}/expense-from-custody', [TripController::class, 'addExpenseFromCustody'])->name('trips.add-expense-from-custody');
    Route::post('/{trip}/settle-custody', [TripController::class, 'settleCustody'])->name('trips.settle-custody');
    Route::get('/{trip}/custody-details', [TripController::class, 'getCustodyDetails'])->name('trips.custody-details');
    
    // Settlement routes (تسوية الرحلة)
    Route::post('/{trip}/settle', [TripController::class, 'settleTrip'])->name('trips.settle');
    Route::get('/{trip}/preview-settlement', [TripController::class, 'previewSettlement'])->name('trips.preview-settlement');
});

Route::prefix('fuel-records')->group(function () {
    Route::get('/', [FuelRecordController::class, 'index'])->name('fuel-records.index');
    Route::get('/create', [FuelRecordController::class, 'create'])->name('fuel-records.create');
    Route::post('/', [FuelRecordController::class, 'store'])->name('fuel-records.store');
    Route::get('/{fuelRecord}', [FuelRecordController::class, 'show'])->name('fuel-records.show');
    Route::get('/{fuelRecord}/edit', [FuelRecordController::class, 'edit'])->name('fuel-records.edit');
    Route::put('/{fuelRecord}', [FuelRecordController::class, 'update'])->name('fuel-records.update');
    Route::delete('/{fuelRecord}', [FuelRecordController::class, 'destroy'])->name('fuel-records.destroy');
});

Route::prefix('toll-cards')->group(function () {
    Route::get('/', [TollCardController::class, 'index'])->name('toll-cards.index');
    Route::get('/create', [TollCardController::class, 'create'])->name('toll-cards.create');
    Route::post('/', [TollCardController::class, 'store'])->name('toll-cards.store');
    Route::get('/{tollCard}', [TollCardController::class, 'show'])->name('toll-cards.show');
    Route::get('/{tollCard}/edit', [TollCardController::class, 'edit'])->name('toll-cards.edit');
    Route::put('/{tollCard}', [TollCardController::class, 'update'])->name('toll-cards.update');
    Route::delete('/{tollCard}', [TollCardController::class, 'destroy'])->name('toll-cards.destroy');
});

Route::prefix('fines')->group(function () {
    Route::get('/', [FineController::class, 'index'])->name('fines.index');
    Route::get('/create', [FineController::class, 'create'])->name('fines.create');
    Route::post('/', [FineController::class, 'store'])->name('fines.store');
    Route::get('/{fine}', [FineController::class, 'show'])->name('fines.show');
    Route::get('/{fine}/edit', [FineController::class, 'edit'])->name('fines.edit');
    Route::put('/{fine}', [FineController::class, 'update'])->name('fines.update');
    Route::delete('/{fine}', [FineController::class, 'destroy'])->name('fines.destroy');
});

Route::prefix('maintenance-records')->group(function () {
    Route::get('/', [MaintenanceRecordController::class, 'index'])->name('maintenance-records.index');
    Route::get('/create', [MaintenanceRecordController::class, 'create'])->name('maintenance-records.create');
    Route::post('/', [MaintenanceRecordController::class, 'store'])->name('maintenance-records.store');
    Route::get('/{maintenanceRecord}', [MaintenanceRecordController::class, 'show'])->name('maintenance-records.show');
    Route::get('/{maintenanceRecord}/edit', [MaintenanceRecordController::class, 'edit'])->name('maintenance-records.edit');
    Route::put('/{maintenanceRecord}', [MaintenanceRecordController::class, 'update'])->name('maintenance-records.update');
    Route::delete('/{maintenanceRecord}', [MaintenanceRecordController::class, 'destroy'])->name('maintenance-records.destroy');
});