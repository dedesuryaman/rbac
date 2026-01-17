<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OpdController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show')->middleware('auth');

     Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');

});

Route::middleware(['auth'])->group(function () {

    Route::middleware('role:super-admin')->group(function () {
        Route::get('/super-admin', fn () => 'Super Admin Area');
    });

    Route::middleware('permission:user.view')->group(function () {
        Route::get('/users', fn () => 'User List');
    });

    Route::middleware('permission:user.view')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::middleware('permission:role.view')->group(function () {
        Route::resource('roles', RoleController::class);
    });

     Route::resource('users', UserController::class)
        ->middleware('permission:user.view');

    Route::resource('roles', RoleController::class)
        ->middleware('permission:role.view');


});

Route::middleware(['auth','permission:permission.view'])
    ->group(function () {

        Route::get('/permissions', [PermissionController::class, 'index'])
            ->name('permissions.index');

        Route::get('/permissions/create', [PermissionController::class, 'create'])
            ->middleware('permission:permission.create')
            ->name('permissions.create');

        Route::post('/permissions', [PermissionController::class, 'store'])
            ->middleware('permission:permission.create')
            ->name('permissions.store');

        Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])
            ->middleware('permission:permission.edit')
            ->name('permissions.edit');

        Route::put('/permissions/{permission}', [PermissionController::class, 'update'])
            ->middleware('permission:permission.edit')
            ->name('permissions.update');

        Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])
            ->middleware('permission:permission.delete')
            ->name('permissions.destroy');
    });

Route::middleware(['auth','permission:project.view'])
    ->group(function () {

        Route::get('/projects', [ProjectController::class, 'index'])
            ->name('projects.index');

        Route::get('/projects/create', [ProjectController::class, 'create'])
            ->middleware('permission:project.create')
            ->name('projects.create');

        Route::post('/projects', [ProjectController::class, 'store'])
            ->middleware('permission:project.create')
            ->name('projects.store');

        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])
            ->middleware('permission:project.edit')
            ->name('projects.edit');

        Route::put('/projects/{project}', [ProjectController::class, 'update'])
            ->middleware('permission:project.edit')
            ->name('projects.update');

        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
            ->middleware('permission:project.delete')
            ->name('projects.destroy');
    });

Route::middleware(['auth','permission:report.view'])
    ->group(function () {

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

    });

    Route::middleware(['auth','permission:setting.manage'])
    ->group(function () {

        Route::resource('settings', SettingController::class)->middleware('can:setting.manage');


    });


    Route::middleware(['auth','permission:opd.view'])
    ->group(function () {

        Route::resource('opds', OpdController::class);
    });


require __DIR__.'/auth.php';
