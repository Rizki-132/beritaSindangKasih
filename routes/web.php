<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\DashboardController;

// Rute Publik (Landing Page)
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/berita/{id}', [PostController::class, 'show'])->name('berita.show');
Route::get('/kategori/{category}', [PostController::class, 'byCategory'])->name('berita.category');

// Rute Autentikasi Laravel UI
Auth::routes();

// Rute Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Rute CRUD Berita secara eksplisit
    Route::get('/admin/posts', [DashboardController::class, 'index'])->name('admin.posts.index');
    Route::get('/admin/posts/create', [DashboardController::class, 'create'])->name('admin.posts.create');
    Route::get('/admin/posts/tabelnews', [DashboardController::class, 'tabelnews'])->name('admin.posts.tabelnews');
    Route::post('/admin/posts', [DashboardController::class, 'store'])->name('admin.posts.store');
    Route::get('/admin/posts/{post}/edit', [DashboardController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/admin/posts/{post}', [DashboardController::class, 'update'])->name('admin.posts.update');
    // Route::delete('/admin/posts/{post}', [DashboardController::class, 'destroy'])->name('admin.posts.destroy');
    Route::get('admin/posts/{post}',  [DashboardController::class, 'destroy'])->name('admin.posts.destroy');
    // Rute Laporan
    Route::get('/admin/posts/export/excel', [DashboardController::class, 'exportExcel'])->name('admin.posts.export.excel');
    Route::get('/admin/posts/export/pdf', [DashboardController::class, 'exportPdf'])->name('admin.posts.export.pdf');
});


