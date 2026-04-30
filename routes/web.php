<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/guest', [AuthController::class, 'guestLogin'])->name('login.guest');
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/fix-admin', function () {
    try {
        // Ensure columns exist
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
            \Illuminate\Support\Facades\Schema::table('users', function ($table) {
                $table->string('role')->default('pengguna')->after('password');
            });
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'status')) {
            \Illuminate\Support\Facades\Schema::table('users', function ($table) {
                $table->string('status')->default('pending')->after('role');
            });
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'password_reset_approved')) {
            \Illuminate\Support\Facades\Schema::table('users', function ($table) {
                $table->boolean('password_reset_approved')->default(true)->after('status');
            });
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'temp_password')) {
            \Illuminate\Support\Facades\Schema::table('users', function ($table) {
                $table->string('temp_password')->nullable()->after('password_reset_approved');
            });
        }

        $admin = \App\Models\User::updateOrCreate(
            ['email' => 'admin@telkomsel.ac.id'],
            [
                'name' => 'Admin Bot',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
                'status' => 'approved',
                'password_reset_approved' => true,
            ]
        );
        return "Database & Admin account fixed! Email: admin@telkomsel.ac.id, Pass: password. Silakan coba login kembali.";
    } catch (\Exception $e) {
        return "Error fixing database: " . $e->getMessage();
    }
});

Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('/home', function () {
        return view('home');
    });
    Route::post('/chat', [ChatController::class, 'handle']);

    Route::middleware(['admin'])->group(function () {
        Route::get('/admin', [DashboardController::class, 'index']);
        
        // User approvals
        Route::post('/users/{id}/approve', [DashboardController::class, 'approveUser']);
        Route::post('/users/{id}/reject', [DashboardController::class, 'rejectUser']);
        Route::post('/users/{id}/reset-password-approve', [DashboardController::class, 'approvePasswordReset']);

        // CRUD routes for users
        Route::post('/users', [DashboardController::class, 'storeUser']);
        Route::get('/users/{id}/edit', [DashboardController::class, 'editUser']);
        Route::put('/users/{id}', [DashboardController::class, 'updateUser']);
        Route::delete('/users/{id}', [DashboardController::class, 'destroyUser']);

        // CRUD for data_penjualan
        Route::post('/data-penjualan', [DashboardController::class, 'storeDataPenjualan']);
        Route::get('/data-penjualan/{id}/edit', [DashboardController::class, 'editDataPenjualan']);
        Route::put('/data-penjualan/{id}', [DashboardController::class, 'updateDataPenjualan']);
        Route::delete('/data-penjualan/{id}', [DashboardController::class, 'destroyDataPenjualan']);

        // CRUD for data_produk
        Route::post('/data-produk', [DashboardController::class, 'storeDataProduk']);
        Route::get('/data-produk/{id}/edit', [DashboardController::class, 'editDataProduk']);
        Route::put('/data-produk/{id}', [DashboardController::class, 'updateDataProduk']);
        Route::delete('/data-produk/{id}', [DashboardController::class, 'destroyDataProduk']);

        // CRUD for info_umum
        Route::post('/info-umum', [DashboardController::class, 'storeInfoUmum']);
        Route::get('/info-umum/{id}/edit', [DashboardController::class, 'editInfoUmum']);
        Route::put('/info-umum/{id}', [DashboardController::class, 'updateInfoUmum']);
        Route::delete('/info-umum/{id}', [DashboardController::class, 'destroyInfoUmum']);
    });
});