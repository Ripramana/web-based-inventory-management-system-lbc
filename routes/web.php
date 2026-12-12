<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AssetIncomingController;
use App\Http\Controllers\AssetOutgoingController;
use App\Http\Controllers\IncomingReportController;
use App\Http\Controllers\OutgoingReportController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AssetHistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProcurementController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('assets', AssetController::class);
    Route::resource('categories', CategoryController::class); 
    Route::resource('units', UnitController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('asset_incomings', AssetIncomingController::class)->except(['create', 'show', 'edit', 'update']);
    Route::resource('asset_outgoings', AssetOutgoingController::class)->except(['create', 'show', 'edit']);

    });

Route::middleware(['auth', 'verified', 'is_admin'])->group(function () {

    Route::resource('suppliers', SupplierController::class);
    Route::resource('procurements', ProcurementController::class);

    Route::get('/laporan-pengadaan', [App\Http\Controllers\ProcurementReportController::class, 'index'])->name('reports.procurement.index');
    Route::get('/laporan-pengadaan/pdf', [App\Http\Controllers\ProcurementReportController::class, 'exportPdf'])->name('reports.procurement.pdf');
    Route::get('/laporan-stok', [StockReportController::class, 'index'])->name('reports.stock.index');
    Route::get('/laporan-stok/pdf', [StockReportController::class, 'exportPdf'])->name('reports.stock.pdf');
    Route::get('/laporan-aset-masuk', [IncomingReportController::class, 'index'])->name('reports.incoming.index');
    Route::get('/laporan-aset-masuk/pdf', [IncomingReportController::class, 'exportPdf'])->name('reports.incoming.pdf');
    Route::get('/laporan-aset-keluar', [OutgoingReportController::class, 'index'])->name('reports.outgoing.index');
    Route::get('/laporan-aset-keluar/pdf', [OutgoingReportController::class, 'exportPdf'])->name('reports.outgoing.pdf');


    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/histori-aset', [AssetHistoryController::class, 'index'])->name('histori.index');

    });

require __DIR__.'/auth.php';
