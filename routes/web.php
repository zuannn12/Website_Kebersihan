<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CleanupController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\HistoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (Auth::user() && Auth::user()->isAdmin()) {
        return redirect('/admin');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
});

Route::middleware('auth')->group(function () {

    Route::get(
        '/reports/create',
        [ReportController::class, 'create']
    )->name('reports.create');

    Route::post(
        '/reports',
        [ReportController::class, 'store']
    )->name('reports.store');

});

Route::middleware([
    'auth',
    'admin'
])->group(function () {

    Route::get(
        '/admin',
        [AdminController::class, 'dashboard']
    )->name('admin.dashboard');

    Route::get(
        '/admin/reports',
        [ReportController::class, 'adminIndex']
    )->name('admin.reports');

    Route::post(
        '/admin/reports/{report}/approve',
        [ReportController::class, 'approve']
    )->name('admin.reports.approve');

    Route::post(
        '/admin/reports/{report}/reject',
        [ReportController::class, 'reject']
    )->name('admin.reports.reject');

    Route::get(
        '/admin/cleanups',
        [CleanupController::class, 'adminIndex']
    )->name('admin.cleanups');

    Route::post(
        '/admin/cleanups/{cleanup}/approve',
        [CleanupController::class, 'approve']
    )->name('admin.cleanups.approve');

    Route::post(
        '/admin/cleanups/{cleanup}/reject',
        [CleanupController::class, 'reject']
    )->name('admin.cleanups.reject');

    Route::get(
        '/admin/users',
        [AdminController::class, 'users']
    )->name('admin.users');

    Route::get(
        '/admin/history',
        [AdminController::class, 'history']
    )->name('admin.history');

    Route::get(
        '/admin/report/pdf',
        [AdminController::class, 'generateReport']
    )->name('admin.report.pdf');

    Route::get(
        '/admin/users/{user}/edit-points',
        [AdminController::class, 'editPoints']
    )->name('admin.users.edit-points');

    Route::patch(
        '/admin/users/{user}/points',
        [AdminController::class, 'updatePoints']
    )->name('admin.users.update-points');

});

Route::get(
    '/reports',
    [ReportController::class, 'publicIndex']
)->name('reports.index');


Route::middleware('auth')->group(function () {

    Route::get(
        '/cleanups/create/{report}',
        [CleanupController::class, 'create']
    )->name('cleanups.create');

    Route::post(
        '/cleanups',
        [CleanupController::class, 'store']
    )->name('cleanups.store');

});

Route::middleware('auth')->group(function () {

    Route::get(
        '/rewards',
        [RewardController::class, 'index']
    )->name('rewards.index');

    Route::post(
        '/rewards/{reward}/redeem',
        [RewardController::class, 'redeem']
    )->name('rewards.redeem');

});
require __DIR__.'/auth.php';
