<?php

use App\Http\Controllers\Admin\MasterMenuController;
use App\Http\Controllers\Admin\MasterRoleController;
use App\Http\Controllers\Admin\MasterRoleMenuController;
use App\Http\Controllers\Admin\MasterBranchController;
use App\Http\Controllers\Admin\MasterMembershipPackageController;
use App\Http\Controllers\Admin\MasterUserController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RoleSwitchController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// ── Auth Routes ──────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ── Redirect root ke login atau dashboard ────────────────────────────────────
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

// ── Admin Routes (harus login) ────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Laporan
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');

    // Role Switcher
    Route::post('/role/switch', [RoleSwitchController::class, 'switch'])->name('role.switch');

    // Member Management
    Route::resource('members', MemberController::class)->names('members');

    // Kasir / Pembayaran
    Route::resource('pembayaran', PaymentController::class)->parameters(['pembayaran' => 'payment'])->names('pembayaran');

    // ── Master Data ──────────────────────────────────────────────────────────
    Route::prefix('master')->name('master.')->group(function () {

        // Master Role
        Route::resource('roles', MasterRoleController::class)
            ->names('roles');

        // Master Menu
        Route::resource('menus', MasterMenuController::class)
            ->names('menus');
        Route::post('menus/reorder', [MasterMenuController::class, 'reorder'])
            ->name('menus.reorder');

        // Hak Akses (Role-Menu)
        Route::get('role-menus', [MasterRoleMenuController::class, 'index'])
            ->name('role-menus.index');
        Route::get('role-menus/{role}/edit', [MasterRoleMenuController::class, 'edit'])
            ->name('role-menus.edit');
        Route::put('role-menus/{role}', [MasterRoleMenuController::class, 'update'])
            ->name('role-menus.update');

        // Master User
        Route::resource('users', MasterUserController::class)
            ->names('users');

        // Master Cabang (Branches)
        Route::resource('branches', MasterBranchController::class)
            ->names('branches');

        // Master Paket Membership (Membership Packages)
        Route::resource('packages', MasterMembershipPackageController::class)
            ->names('packages');
    });
});
