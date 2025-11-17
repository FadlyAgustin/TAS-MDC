<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ContainerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SalesOrderController as AdminSalesOrderController;
use App\Http\Controllers\Finance\DashboardController as FinanceDashboardController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Finance\SaldoController;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
use App\Http\Controllers\Tenant\SalesOrderController as TenantSalesOrderController;

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// LOGIN PAGE (umum)
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Dashboard Route
Route::prefix('admin')->middleware(['auth:admin', 'role:warehouse'])->group(function () {
    // Warehouse Dashboard Route
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('warehouse.dashboard.index');
    Route::get('/dashboard/export/excel', [AdminDashboardController::class, 'exportExcel'])->name('warehouse.dashboard.export.excel');
    Route::get('/dashboard/export/pdf', [AdminDashboardController::class, 'exportPdf'])->name('warehouse.dashboard.export.pdf');

    // Tenant Management Route
    Route::get('/management-tenant', [TenantController::class, 'managementTenant'])->name('warehouse.tenant.index');
    Route::post('/tenant/store', [TenantController::class, 'store'])->name('warehouse.tenant.store');
    Route::put('/tenant/update/{id}', [TenantController::class, 'update'])->name('warehouse.tenant.update');
    Route::delete('/tenant/delete/{id}', [TenantController::class, 'delete'])->name('warehouse.tenant.delete');

    // Admin Sales Order Route
    Route::get('/order', [AdminSalesOrderController::class, 'order'])->name('warehouse.order.index');
    Route::get('/order/detail/{id}', [AdminSalesOrderController::class, 'show'])->name('warehouse.order.detail');
    Route::post('/order/status/{id}', [AdminSalesOrderController::class, 'submit'])->name('warehouse.order.submit');

    // Brand Management Route
    Route::get('/brand', [BrandController::class, 'brand'])->name('warehouse.brand.index');
    Route::post('/brand', [BrandController::class, 'store'])->name('warehouse.brand.store');
    Route::put('/brand/{id}', [BrandController::class, 'update'])->name('warehouse.brand.update');
    Route::delete('/brand/{id}', [BrandController::class, 'destroy'])->name('warehouse.brand.delete');

    // Container Management Route
    Route::get('/container', [ContainerController::class, 'container'])->name('warehouse.container.index');
    Route::post('/container/store', [ContainerController::class, 'store'])->name('warehouse.container.store');
    Route::put('/container/update/{id}', [ContainerController::class, 'update'])->name('warehouse.container.update');
    Route::delete('/container/delete/{id}', [ContainerController::class, 'destroy'])->name('warehouse.container.delete');
});

// Admin Dashboard Route
Route::prefix('finance')->middleware(['auth:admin', 'role:finance'])->group(function () {
    // Warehouse Dashboard Route
    Route::get('/dashboard', [FinanceDashboardController::class, 'dashboard'])->name('finance.dashboard.index');

    // Finance Export Routes
    Route::get('/finance/export-excel', [FinanceDashboardController::class, 'exportExcel'])->name('finance.exportExcel');
    Route::get('/finance/export-pdf', [FinanceDashboardController::class, 'exportPDF'])->name('finance.exportPDF');

    Route::get('/saldo', [SaldoController::class, 'saldo'])->name('finance.saldo.index');
});

// Tenant Dashboard Route
Route::prefix('tenant')->middleware(['auth:tenant'])->group(function () {
    Route::get('/dashboard', [TenantDashboardController::class, 'dashboard'])->name('tenant.dashboard.index');
    Route::get('/api/order-summary', [TenantDashboardController::class, 'orderSummary']);

    // Tenant Sales Order Route
    Route::get('/order', [TenantSalesOrderController::class, 'order'])->name('tenant.order.index');
    Route::post('/order', [TenantSalesOrderController::class, 'store'])->name('tenant.store');

    // Tenant Sales Order Detail Route
    Route::get('/order/detail/{id}', [TenantSalesOrderController::class, 'show'])->name('tenant.order.detail');
    Route::post('/order/submit/{id}', [TenantSalesOrderController::class, 'submit'])->name('tenant.order.submit');
    Route::get('/order/report/{id}', [TenantSalesOrderController::class, 'report'])->name('tenant.order.report');
});
