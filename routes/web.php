<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ImageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rute Publik (Landing Page)
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('storage/{filename}', [ImageController::class, 'show'])->name('storage.show');
Route::get('/berita/{id}', [PostController::class, 'show'])->name('berita.show');
Route::get('/kategori/{category}', [PostController::class, 'byCategory'])->name('berita.category');

// Rute Autentikasi Laravel UI
Auth::routes();

// Rute Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('admin/posts/tabelnews', [DashboardController::class, 'tabelnews'])->name('admin.posts.tabelnews');
    Route::get('/admin/posts/{post}/edit', [DashboardController::class, 'edit'])->name('admin.posts.edit');
    Route::get('admin/posts/create', [DashboardController::class, 'create'])->name('admin.posts.create');
    Route::post('admin/posts/store', [DashboardController::class, 'store'])->name('admin.posts.store');
    Route::put('/admin/posts/{post}', [DashboardController::class, 'update'])->name('admin.posts.update');
    Route::delete('/admin/posts/{post}', [DashboardController::class, 'destroy'])->name('admin.posts.destroy');
    // dan seterusnya
    
    // Rute Laporan
    Route::get('/admin/posts/export/excel', [DashboardController::class, 'exportExcel'])->name('admin.posts.export.excel');
    Route::get('/admin/posts/export/pdf', [DashboardController::class, 'exportPdf'])->name('admin.posts.export.pdf');
});


