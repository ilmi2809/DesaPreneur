<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\UMKMController;
use App\Http\Controllers\AdminUmkmController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\PengurusController;
use App\Http\Middleware\PengurusMiddleware;
use App\Http\Controllers\KecamatanDesaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardLandingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;

// Halaman publik (tamu)
Route::get('/', [HomeController::class, 'index'])->name('landing-page');
Route::get('/category/{category}', [HomeController::class, 'showProductsByCategory'])->name('landing.category');
Route::get('/umkms/by-desa', [HomeController::class, 'showUmkmsByDesa'])->name('umkms.by-desa');
Route::get('/umkms/{umkm}', [HomeController::class, 'show']);
Route::get('/products-guest/{product}', [HomeController::class, 'showProduct'])->name('products.showguest');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/umkms-guest/{umkm}', [HomeController::class, 'show'])->name('umkms.detail');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardLandingController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/{category}', [DashboardLandingController::class, 'showProductsByCategory'])->name('dashboard.category');
    Route::get('/dashboard-by-desa', [DashboardLandingController::class, 'showUmkmsByDesa'])->name('dashboard.by-desa');
    Route::get('/products/{product}', [DashboardLandingController::class, 'showProduct'])->name('products.show');
    Route::get('/umkms-user/{umkm}', [DashboardLandingController::class, 'show'])->name('umkms.userdetail');
});

Route::controller(AuthenticatedSessionController::class)->group(function () {
    Route::get('login', 'create')->name('login');
    Route::post('login', 'authenticate');
    Route::post('logout', 'logout')->name('logout');
});

// Pemilik UMKM dan pengguna yang login. Cek kepemilikan ada di controller.
Route::middleware('auth')->group(function () {
    Route::get('/umkm/create', [UMKMController::class, 'create'])->name('umkms.create');
    Route::get('/umkm/{umkm}', [UMKMController::class, 'show'])->name('umkm.show');
    Route::post('/umkms', [UMKMController::class, 'store'])->name('umkms.store');
    Route::get('/toko/{umkm}', [UMKMController::class, 'toko'])->name('toko');
    Route::put('/toko/{umkm}', [UMKMController::class, 'update'])->name('toko.update');
    Route::put('/umkms/{umkm}', [UMKMController::class, 'update'])->name('umkms.update');

    Route::get('/products-up/upload', [ProductController::class, 'showUploadForm'])->name('products.upload');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::post('/product/{id}/like', [LikeController::class, 'likeProduct'])->name('product.like');
    Route::post('/products/{product}/like', [LikeController::class, 'likeProduct'])->name('products.like');
    Route::get('/favorites', [LikeController::class, 'getUserFavorites'])->name('favorites');
    Route::delete('/favorites/{product}', [LikeController::class, 'destroy'])->name('favorites.destroy');
});

Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin', [AdminUmkmController::class, 'index'])->name('admin.dashboard');
    Route::put('/admin/umkm/{umkm}/setujui', [AdminUmkmController::class, 'setujui'])->name('admin.umkm.setujui');
    Route::delete('/admin/umkm/{umkm}/tolak', [AdminUmkmController::class, 'tolak'])->name('admin.umkm.tolak');
    Route::get('/admin/umkm/{umkm}/lihat', [AdminUmkmController::class, 'lihat'])->name('admin.umkm.lihat');
    Route::get('/admin/umkm/{umkm}', [AdminUmkmController::class, 'show'])->name('admin.umkm.show');
    Route::delete('/admin/umkm/{umkm}/hapus', [AdminUmkmController::class, 'hapus'])->name('admin.umkm.hapus');
    Route::get('/admin/umkm', [AdminUmkmController::class, 'umkmIndex'])->name('admin.umkm.index');
    Route::get('/admin/umkm-aktif', [UMKMController::class, 'indexAktif'])->name('admin.umkm-aktif.index');

    Route::get('/admin/form-umkm', [KecamatanDesaController::class, 'index'])->name('admin.form-umkm.index');
    Route::post('/admin/form-umkm', [KecamatanDesaController::class, 'store'])->name('admin.form-umkm.store');
    Route::delete('/admin/form-umkm/{kecamatan}', [KecamatanDesaController::class, 'destroy'])->name('admin.form-umkm.destroy');
    Route::delete('/admin/form-umkm/desa/{desa}', [KecamatanDesaController::class, 'destroyDesa'])->name('admin.form-umkm.destroyDesa');

    // Halaman produk di dashboard admin
    Route::get('/umkm/produk/{umkm_id}', [UMKMController::class, 'showProducts'])->name('umkm.produk');
    Route::get('/products/{id}/editnew', [ProductController::class, 'editNew'])->name('products.editnew');
    Route::get('/products/{product}/details', [ProductController::class, 'details'])->name('products.details');
});

Route::middleware(['auth', PengurusMiddleware::class])->group(function () {
    Route::get('/pengurus', [PengurusController::class, 'index'])->name('pengurus.dashboard');
    Route::get('/pengurus/umkm', [PengurusController::class, 'umkm'])->name('pengurus.umkm');
    Route::get('/pengurus/statistik', [PengurusController::class, 'statistik'])->name('pengurus.statistik');
});

Route::get('/desas/{kecamatan}', [UMKMController::class, 'getDesasByKecamatan'])->name('desas.by-kecamatan');
Route::get('/umkms/products/mostLiked/{id}', [LikeController::class, 'getMostLikedProducts'])->name('umkms.products.mostLiked');
Route::get('/recommendation/{id}', [ProductController::class, 'recommendationDetail'])->name('recommendation-detail');
