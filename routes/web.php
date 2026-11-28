<?php

use Illuminate\Support\Facades\Route;

// Authentication Controllers
use App\Http\Controllers\Auth\UserLoginController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\LogoutController;

// Main Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemRequestController;
use App\Http\Controllers\LendingController;

// Lending Action Controllers
use App\Http\Controllers\LendingAction\ApproveLendingController;
use App\Http\Controllers\LendingAction\RejectLendingController;
use App\Http\Controllers\LendingAction\ReturnLendingController;
use App\Http\Controllers\LendingAction\RequestReturnController;
use App\Http\Controllers\LendingAction\CancelLendingController;


// ==========================================
// AUTHENTICATION
// ==========================================

// User Login
Route::middleware('guest')->group(function () {

    Route::get('/login', [UserLoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [UserLoginController::class, 'store'])
        ->name('login.store');

});


// Admin Login
Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [AdminLoginController::class, 'create'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminLoginController::class, 'store'])
        ->name('admin.login.store');

});


// Logout
Route::post('/logout', LogoutController::class)
    ->middleware('auth')
    ->name('logout');


// ==========================================
// ADMIN AREA (Admin only)
// Didaftarkan lebih dulu agar /items/create tidak tertangkap oleh /items/{item}
// ==========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // ======================================
    // USER MANAGEMENT
    // ======================================

    Route::resource('users', UserController::class)
        ->names('users');

    Route::resource('admins', AdminController::class);


    // ======================================
    // INVENTORY MANAGEMENT
    // ======================================

    Route::get('/inventory', [ItemController::class, 'inventory'])
        ->name('inventory');

    // Permintaan barang baru dari user (hanya dibaca admin)
    Route::get('/admin/item-requests', [ItemRequestController::class, 'index'])
        ->name('admin.item-requests');

    Route::post('/admin/item-requests/read-all', [ItemRequestController::class, 'markAllRead'])
        ->name('admin.item-requests.read-all');

    Route::post('/admin/item-requests/{itemRequest}/read', [ItemRequestController::class, 'markRead'])
        ->name('admin.item-requests.read');

    // Tambah / ubah / hapus barang (index & show ada di area login di bawah)
    Route::resource('items', ItemController::class)
        ->except(['index', 'show']);


    // ======================================
    // LENDING DASHBOARD
    // ======================================

    Route::get('/admin/borrowing-requests', [LendingController::class, 'adminIndex'])
        ->name('lendings.admin-index');

    Route::get('/admin/return-confirmation', [LendingController::class, 'returnConfirmation'])
        ->name('admin.return-confirmation');

    Route::get('/admin/lending-history', [LendingController::class, 'lendingHistory'])
        ->name('lendings.adminhistory');


    // ======================================
    // LENDING ACTIONS (admin)
    // ======================================

    Route::prefix('lendings')
        ->name('lendings.')
        ->group(function () {

            // Pending -> Approved (stok berkurang)
            Route::post('/approve', ApproveLendingController::class)
                ->name('approve');

            // Pending -> Rejected
            Route::post('/reject', RejectLendingController::class)
                ->name('reject');

            // ReturnRequested -> Returned (stok kembali)
            Route::post('/return', ReturnLendingController::class)
                ->name('return');

        });

});


// ==========================================
// AUTHENTICATED AREA
// Admin, Teacher, Student
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // HOMEPAGE
    // ======================================

    Route::get('/', [HomeController::class, 'index'])
        ->name('home');


    // ======================================
    // PROFILE
    // ======================================

    Route::get('/profile', [UserController::class, 'profile'])
        ->name('profile');


    // ======================================
    // ITEM REQUEST
    // ======================================

    Route::get('/items/request', [ItemController::class, 'requestItemForm'])
        ->name('items.request');

    Route::post('/items/request', [ItemController::class, 'submitRequest'])
        ->name('items.request.store');


    // ======================================
    // ITEMS (hanya lihat daftar & detail)
    // ======================================

    Route::resource('items', ItemController::class)
        ->only(['index', 'show']);


    // ======================================
    // LENDINGS (user)
    // ======================================

    Route::resource('lendings', LendingController::class)
        ->only(['index', 'create', 'store']);

    Route::get('/lendings/show/{id}', [LendingController::class, 'show'])
        ->name('lendings.show');

    Route::get('/user/lending-history', [LendingController::class, 'userLendingHistory'])
        ->name('lendings.userhistory');

    // Approved -> ReturnRequested (user menekan "Return Item")
    Route::post('/lendings/{lending}/return-request', RequestReturnController::class)
        ->name('lendings.return-request');

    // Pending / Upcoming -> Cancelled
    Route::post('/lendings/{lending}/cancel', CancelLendingController::class)
        ->name('lendings.cancel');

});
