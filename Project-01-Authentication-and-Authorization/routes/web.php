<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web routes
|--------------------------------------------------------------------------
|
| Two separate questions are answered for every request:
|
|   1. AUTHENTICATION  "Who are you?"        -> middleware `auth`   (logged in or not)
|   2. AUTHORIZATION   "Are you allowed?"    -> middleware `permission:...` (Spatie)
|
| The login / register / logout routes live in routes/auth.php.
|
*/

// Home: send visitors to the right place.
Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'dashboard' : 'login');
})->name('home');

// Everything below needs a logged-in user. A guest is redirected to /login.
Route::middleware('auth')->group(function () {

    // Dashboard: any logged-in user may open it (no permission needed).
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // ---- Permissions ---------------------------------------------------
    // Every single route has its own permission check.
    Route::prefix('permissions')->name('permissions.')->controller(PermissionController::class)->group(function () {
        Route::get('/', 'index')->middleware('permission:view permissions')->name('index');
        Route::get('/create', 'create')->middleware('permission:create permissions')->name('create');
        Route::post('/', 'store')->middleware('permission:create permissions')->name('store');
        Route::get('/{permission}/edit', 'edit')->middleware('permission:edit permissions')->name('edit');
        Route::put('/{permission}', 'update')->middleware('permission:edit permissions')->name('update');
        Route::delete('/{permission}', 'destroy')->middleware('permission:delete permissions')->name('destroy');
    });

    // ---- Roles ---------------------------------------------------------
    Route::prefix('roles')->name('roles.')->controller(RoleController::class)->group(function () {
        Route::get('/', 'index')->middleware('permission:view roles')->name('index');
        Route::get('/create', 'create')->middleware('permission:create roles')->name('create');
        Route::post('/', 'store')->middleware('permission:create roles')->name('store');
        Route::get('/{role}/edit', 'edit')->middleware('permission:edit roles')->name('edit');
        Route::put('/{role}', 'update')->middleware('permission:edit roles')->name('update');
        Route::delete('/{role}', 'destroy')->middleware('permission:delete roles')->name('destroy');
    });

    // ---- User roles (who has which role) ---------------------------------
    Route::prefix('users')->name('users.')->controller(UserRoleController::class)->group(function () {
        Route::get('/', 'index')->middleware('permission:view users')->name('index');
        Route::get('/create', 'create')->middleware('permission:create users')->name('create');
        Route::post('/', 'store')->middleware('permission:create users')->name('store');
        Route::get('/{user}/edit', 'edit')->middleware('permission:assign roles')->name('edit');
        Route::put('/{user}', 'update')->middleware('permission:assign roles')->name('update');
    });
});

require __DIR__.'/auth.php';
