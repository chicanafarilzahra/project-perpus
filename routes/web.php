<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoanHistoryController;

// ================== SISWA ==================
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\BookController as SiswaBook;
use App\Http\Controllers\Siswa\LoanController as SiswaLoan;
use App\Http\Controllers\Siswa\DendaController as SiswaDenda;
use App\Http\Controllers\Siswa\ProfileController as SiswaProfile;
use App\Http\Controllers\Siswa\ReturnController as SiswaReturn;

// ================== GURU ==================
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\BookController as GuruBook;
use App\Http\Controllers\Guru\LoanController as GuruLoan;

// ================== ADMIN ==================
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BookController as AdminBook;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\LoanController as AdminLoan;
use App\Http\Controllers\Admin\FineController as AdminFine;

// ================== AUTH ==================
use App\Http\Controllers\AuthController;

// ================== DEFAULT ==================
Route::get('/', function () {
    return redirect()->route('login');
});

// ================== AUTH ROUTES ==================
Auth::routes();

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ================== RIWAYAT (UMUM) ==================
Route::middleware(['auth'])->group(function () {
    Route::get('/riwayat', [LoanHistoryController::class, 'index'])->name('riwayat.index');
});

// ==================================================
// =============== SISWA ROUTES =====================
// ==================================================
Route::prefix('siswa')
    ->middleware(['auth', 'role:siswa'])
    ->name('siswa.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');

        // Buku
        Route::get('/books', [SiswaBook::class, 'index'])->name('books.index');
        Route::post('/books/{id}/pinjam', [SiswaBook::class, 'pinjam'])->name('books.pinjam');
        Route::post('/books/{id}/kembalikan', [SiswaBook::class, 'kembalikan'])->name('books.kembalikan');

        // Peminjaman
        Route::get('/loans', [SiswaLoan::class, 'index'])->name('loans.index');
        Route::get('/loans/history', [SiswaLoan::class, 'history'])->name('loans.history');
        Route::post('/loans/store', [SiswaLoan::class, 'store'])->name('loans.store');
        Route::post('/loans/{loan}/return', [SiswaLoan::class, 'return'])->name('loans.return');

        // Edit / Hapus peminjaman
        Route::get('/loans/{loan}/edit', [SiswaLoan::class, 'edit'])->name('loans.edit');
        Route::put('/loans/{loan}', [SiswaLoan::class, 'update'])->name('loans.update');
        Route::delete('/loans/{loan}', [SiswaLoan::class, 'destroy'])->name('loans.destroy');

        // Profil
        Route::get('/profile', [SiswaProfile::class, 'index'])->name('profile');

        // Denda
        Route::get('/denda', [SiswaDenda::class, 'index'])->name('denda.index');

        // Pengembalian
        Route::get('/returns', [SiswaReturn::class, 'index'])->name('returns.index');
        Route::delete('/returns/{loan}', [SiswaReturn::class, 'destroy'])->name('returns.destroy');
    });

// ==================================================
// =============== GURU ROUTES ======================
// ==================================================
Route::prefix('guru')
    ->middleware(['auth', 'role:guru'])
    ->name('guru.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');

        // Buku
        Route::get('/books', [GuruBook::class, 'index'])->name('books.index');

        // Peminjaman
        Route::get('/loans', [GuruLoan::class, 'index'])->name('loans.index');
        Route::get('/loans/history', [GuruLoan::class, 'history'])->name('loans.history');
        Route::post('/loans/store', [GuruLoan::class, 'store'])->name('loans.store');
        Route::post('/loans/{loan}/return', [GuruLoan::class, 'return'])->name('loans.return');
    });

// ==================================================
// =============== ADMIN ROUTES =====================
// ==================================================
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Buku, User, Loan (CRUD)
        Route::resource('/books', AdminBook::class);
        Route::resource('/users', AdminUser::class);
        Route::put('/users/{user}/update-role', [AdminUser::class, 'updateRole'])->name('users.updateRole');

        Route::resource('/loans', AdminLoan::class);

        // Penghapusan user manual
        Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('users.destroy');

        // Tombol tindakan pinjam & pengembalian
        Route::patch('/loans/return/{loan}', [AdminLoan::class, 'returnBook'])->name('loans.return');
        Route::patch('/loans/{id}/approve', [AdminLoan::class, 'approveLoan'])->name('loans.approve');
        Route::patch('/loans/{id}/reject', [AdminLoan::class, 'rejectLoan'])->name('loans.reject');
        Route::patch('/loans/{id}/approve-return', [AdminLoan::class, 'approveReturn'])->name('loans.approveReturn');

        // Denda
        Route::get('/fines', [AdminFine::class, 'index'])->name('fines.index');
    });
