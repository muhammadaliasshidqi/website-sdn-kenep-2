<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Menu Berita
Route::get('/berita', function () {
    return view('pages.berita');
});

// Menu Data Sekolah
Route::get('/profile', function () {
    return view('pages.profile');
});
Route::get('/data-guru', function () {
    return view('pages.data-guru');
});
Route::get('/data-siswa', function () {
    return view('pages.data-siswa');
});
Route::get('/data-kurikulum', function () {
    return view('pages.data-kurikulum');
});
Route::get('/sarana', function () {
    return view('pages.sarana');
});

// Menu Layanan Guru
Route::get('/layanan-administrasi', function () {
    return view('pages.layanan-administrasi');
});
Route::get('/layanan-ektrakurikuler', function () {
    return view('pages.layanan-ektrakurikuler');
});
Route::get('/layanan-bk', function () {
    return view('pages.layanan-bk');
});

// Menu Survei Masyarakat
Route::get('/kritik-saran', function () {
    return view('pages.kritik-saran');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Auth
    Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login']);
    Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // CRUD Routes
        Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
        Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);
        Route::resource('students', \App\Http\Controllers\Admin\StudentController::class);
        Route::resource('kritiksaran', \App\Http\Controllers\Admin\KritikSaranController::class)->only(['index', 'destroy']);
    });
});
