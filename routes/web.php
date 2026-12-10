<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('kasir.dashboard');
})->middleware(['auth'])->name('dashboard');


Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

    // Route Manajemen Produk
    Route::resource('/admin/products', ProductController::class)
    ->only(['index', 'show', 'edit', 'update', 'destroy'])
    ->names('admin.products');
    
    // Route Manajemen Kategori
    Route::resource('/admin/categories', CategoryController::class)
        ->names('admin.categories');

     Route::resource('/admin/suppliers', SupplierController::class)
    ->names('admin.suppliers'); 
    
    Route::resource('/admin/purchases', PurchaseController::class)
    ->names('admin.purchases');

    Route::resource('/admin/sales', SaleController::class)
    ->names('admin.sales');

    // Laporan Penjualan
    Route::get('/admin/reports', [ReportController::class, 'index'])
    ->name('admin.reports.index');

});


Route::middleware(['auth', 'role:kasir'])->group(function () {

    // Halaman utama kasir
    Route::get('/kasir/dashboard', function () {
        return redirect()->route('kasir.sales.create');
    })->name('kasir.dashboard');

    // Halaman transaksi kasir
    Route::get('/kasir/transaksi', [SaleController::class, 'create'])
        ->name('kasir.sales.create');

    // Menyimpan transaksi kasir
    Route::post('/kasir/transaksi', [SaleController::class, 'store'])
        ->name('kasir.sales.store');

    // Melihat dan mencetak struk transaksi milik kasir
    Route::get('/kasir/transaksi/{sale}', [SaleController::class, 'show'])
        ->name('kasir.sales.show');    

});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
