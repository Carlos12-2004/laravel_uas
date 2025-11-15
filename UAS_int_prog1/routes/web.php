<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MusicController;


// Rute untuk halaman beranda
Route::get('/', [MusicController::class, 'index']);

// Rute untuk genre, artist, dan search
Route::get('/genre/{id}', [MusicController::class, 'genre'])->middleware("auth");
Route::get('/artist/{id}', [MusicController::class, 'artist'])->middleware("auth");
Route::get('/search', [MusicController::class, 'search'])->middleware("auth");

// Rute untuk halaman home
Route::get('/home', [HomeController::class, 'index'])->middleware("auth");

// Rute untuk halaman registrasi
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');

// Rute untuk proses registrasi
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Rute untuk halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Rute untuk proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Rute untuk proses logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Rute halaman tambah
Route::get('/tambah', [MusicController::class, 'tambah']);

//Rute halaman process tambah
Route::post('/tambah', [MusicController::class, 'process_tambah']);

//Rute hapus(blom jadi)
Route::get('/hapus/{id}', [MusicController::class, 'hapus']);

//Rute edit
Route::get('/edit/{id}',[MusicController::class, 'edit']);

//Rute halaman edit process
Route::post('/edit/{id}', [MusicController::class, 'process_edit']);

//Rute halaman about us
Route::get('/about', function () {
    return view('about');
    })->name('about');

//Back ke halaman utama
Route::get('/', [MusicController::class, 'index'])->name('back');


//Dashboard untuk User
// Route::middleware(['auth', 'role:user'])->group(function () {
//     Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.index');
// });

use App\Http\Controllers\UserController;
// Routes untuk user
Route::prefix('user')->middleware(['auth', 'role:user'])->group(function () {
// Halaman dashboard user
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');

// Halaman utama (index) untuk menampilkan genres dan artists
Route::get('/', [UserController::class, 'index'])->name('user.index');

// Halaman genre berdasarkan ID
Route::get('/genre/{id}', [UserController::class, 'genre'])->name('user.genre');

// Halaman artist berdasarkan ID
Route::get('/artist/{id}', [UserController::class, 'artist'])->name('user.artist');

// Halaman hasil pencarian
Route::get('/search', [UserController::class, 'search'])->name('user.search');

// Halaman hasil About us
Route::get('/user/about', function () {
    return view('user.about');
    })->name('user.about');
});


// Dashboard untuk Admin
use App\Http\Controllers\AdminController;

// Group routes dengan prefix 'admin' untuk AdminController
Route::prefix('admin')->group(function () {
// Dashboard Admin
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Halaman untuk melihat semua genre dan artist
Route::get('/index', [AdminController::class, 'index'])->name('admin.index');

// Detail Genre berdasarkan ID
Route::get('/genre/{id}', [AdminController::class, 'genre'])->name('admin.genre');

// Detail Artist berdasarkan ID
Route::get('/artist/{id}', [AdminController::class, 'artist'])->name('admin.artist');

// Fungsi pencarian
Route::get('/search', [AdminController::class, 'search'])->name('admin.search');

// Halaman tambah lagu
Route::get('/tambah', [AdminController::class, 'tambah'])->name('admin.tambah');

// Proses tambah lagu
Route::post('/tambah', [AdminController::class, 'process_tambah'])->name('admin.process_tambah');

// Hapus lagu berdasarkan ID
Route::delete('/hapus/{id}', [AdminController::class, 'hapus'])->name('admin.hapus');

// Halaman edit lagu berdasarkan ID
Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');

// Proses edit lagu berdasarkan ID
Route::put('/edit/{id}', [AdminController::class, 'process_edit'])->name('admin.process_edit');

Route::get('/admin/about', function () {
    return view('admin.about');
    })->name('admin.about');
    
});


use App\Http\Controllers\SuperAdminController;

Route::prefix('superadmin')->name('superadmin.')->middleware('auth')->group(function () {
// Dashboard SuperAdmin
Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

// Halaman melihat semua genre dan artist
Route::get('/index', [SuperAdminController::class, 'index'])->name('superadmin.index');

// Detail Genre
Route::get('/genre/{id}', [SuperAdminController::class, 'genre'])->name('superadmin.genre');

// Detail Artist
Route::get('/artist/{id}', [SuperAdminController::class, 'artist'])->name('superadmin.artist');

// Fungsi Pencarian
Route::get('/search', [SuperAdminController::class, 'search'])->name('superadmin.search');

// Halaman Tambah Lagu
Route::get('/tambah', [SuperAdminController::class, 'tambah'])->name('superadmin.tambah');

// Proses Tambah Lagu
Route::post('/tambah', [SuperAdminController::class, 'process_tambah'])->name('superadmin.process_tambah');

// Halaman Edit Lagu
Route::get('/edit/{id}', [SuperAdminController::class, 'edit'])->name('superadmin.edit');

// Proses Edit Lagu
Route::post('/edit/{id}', [SuperAdminController::class, 'process_edit'])->name('superadmin.process_edit');

// Hapus Lagu
Route::delete('/hapus/{id}', [SuperAdminController::class, 'hapus'])->name('hapus');

// Logout
Route::post('/logout', [SuperAdminController::class, 'destroy'])->name('logout');

Route::get('/about', function () {
    return view('superadmin.about');
})->name('about');

Route::get('/users', [SuperAdminController::class, 'showUser'])->name('users.index');

Route::get('/users/{id}/edit', [SuperAdminController::class, 'edit_user'])->name('users.edit');

Route::put('/users/{id}', [SuperAdminController::class, 'update'])->name('users.update');

Route::delete('/users/{id}', [SuperAdminController::class, 'destroy'])->name('users.destroy');

});
