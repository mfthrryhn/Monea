
<?php

use App\Http\Controllers\AllocationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Registrasi
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'storeRegister'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Dompet
    Route::get('/dompet', [WalletController::class, 'index'])
        ->name('wallets.index');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Alokasi Bulanan
    Route::get('/alokasi', [AllocationController::class, 'index'])
        ->name('allocations.index');

    Route::get('/alokasi/create', [AllocationController::class, 'create'])
        ->name('allocations.create');

    Route::post('/alokasi', [AllocationController::class, 'store'])
        ->name('allocations.store');

    Route::get('/alokasi/{id}', [AllocationController::class, 'show'])
        ->name('allocations.show');

    Route::get('/alokasi/{id}/edit', [AllocationController::class, 'edit'])
        ->name('allocations.edit');

    Route::put('/alokasi/{id}', [AllocationController::class, 'update'])
        ->name('allocations.update');

    Route::delete('/alokasi/{id}', [AllocationController::class, 'destroy'])
        ->name('allocations.destroy');

    // Transaksi
    Route::get('/transaksi', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transaksi/create', [TransactionController::class, 'create'])
        ->name('transactions.create');

    Route::post('/transaksi', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::get('/transaksi/{id}/kwitansi', [TransactionController::class, 'kwitansi'])
        ->name('transaksi.kwitansi');

    // Target Tabungan
    Route::get('/tabungan', [SavingsGoalController::class, 'index'])
        ->name('savings.index');

    Route::get('/tabungan/create', [SavingsGoalController::class, 'create'])
        ->name('savings.create');

    Route::post('/tabungan', [SavingsGoalController::class, 'store'])
        ->name('savings.store');

    Route::get('/tabungan/{id}', [SavingsGoalController::class, 'show'])
        ->name('savings.show');

    Route::get('/tabungan/{id}/setoran', [SavingsGoalController::class, 'contributeForm'])
        ->name('savings.contribute.form');

    Route::post('/tabungan/{id}/setoran', [SavingsGoalController::class, 'contribute'])
        ->name('savings.contribute');


    Route::get('/tabungan/setoran/{id}/kwitansi', [SavingsGoalController::class, 'kwitansiSetoran'])
        ->name('savings.kwitansi-setoran');
    // Laporan
    Route::prefix('laporan')
        ->name('reports.')
        ->controller(LaporanController::class)
        ->group(function () {

            // Laporan Pemasukan dan Pengeluaran
            Route::get('/', 'index')
                ->name('index');

            // Laporan Alokasi Bulanan
            Route::get('/alokasi', 'alokasi')
                ->name('allocations');

            // Export PDF Pemasukan dan Pengeluaran
            Route::get('/export-pemasukan-pengeluaran', 'exportPemasukanPengeluaran')
                ->name('export.pemasukan-pengeluaran');

            // Export PDF Alokasi Bulanan
            Route::get('/export-alokasi', 'exportAlokasi')
                ->name('export.allocations');
        });

    // Pengaturan
    Route::get('/pengaturan', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::get('/pengaturan/profil', [SettingsController::class, 'profile'])
        ->name('settings.profile.index');

    Route::put('/pengaturan/profil', [SettingsController::class, 'updateProfile'])
        ->name('settings.profile');

    Route::get('/pengaturan/password', [SettingsController::class, 'password'])
        ->name('settings.password.index');

    Route::put('/pengaturan/password', [SettingsController::class, 'updatePassword'])
        ->name('settings.password');

    // Kategori Dompet
    Route::get('/kategori-dompet', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::get('/kategori-dompet/tambah', [CategoryController::class, 'create'])
        ->name('categories.create');

    Route::post('/kategori-dompet', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::put('/kategori-dompet/{id}', [CategoryController::class, 'update'])
        ->name('categories.update');

    Route::delete('/kategori-dompet/{id}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

});
