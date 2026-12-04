<?php

use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\RayonController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Petugas\ReportController as PetugasReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TeacherRoomReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home'])->name('root');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:Siswa,Guru'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');
    Route::get('/laporan-saya', [ReportController::class, 'index'])->name('reports.mine.index');
    Route::get('/buat-pengaduan', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/ruangan/{room}/barang', [ReportController::class, 'items'])->name('rooms.items.index');

    Route::middleware('role:Guru')->group(function (): void {
        Route::get('/laporan-saya/export', [ReportController::class, 'exportMine'])
            ->name('reports.mine.export');
        Route::get('/laporan-ruangan', [TeacherRoomReportController::class, 'index'])
            ->name('guru.rooms.reports.index');
    });
});

Route::middleware('auth')->group(function (): void {
    Route::post('/laporan/{report}/status', [ReportController::class, 'changeStatus'])
        ->name('reports.status.update');
    Route::get('/laporan/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/laporan/{report}/lampiran/{attachment}', [ReportController::class, 'attachment'])
        ->name('reports.attachments.show');
});

Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:Petugas Sarpras'])->group(function (): void {
    Route::get('/dashboard', [PetugasReportController::class, 'index'])->name('dashboard');
    Route::get('/penugasan/export', [PetugasReportController::class, 'export'])->name('assignments.export');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Admin'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/{report}/assignment', [AdminReportController::class, 'assign'])->name('reports.assign');

    Route::get('/categories/export', [CategoryController::class, 'export'])->name('categories.export');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('buildings', BuildingController::class)->except(['show']);
    Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('rayons', RayonController::class)->except(['show']);
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::resource('items', ItemController::class);
});
