<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\AdminBorrowingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('anggota.dashboard');

    })->name('dashboard');


    // ================= PROFILE =================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // ================= ADMIN =================
    Route::middleware(['role:admin'])->group(function () {

        // Dashboard
        Route::get('/admin/dashboard', [BookController::class, 'adminDashboard'])
            ->name('admin.dashboard');

        // Buku
        Route::resource('books', BookController::class);

        Route::get('/books/{book}/detail', [BookController::class, 'show'])
            ->name('books.detail');

        // Peminjaman
        Route::get('/peminjaman', [AdminBorrowingController::class, 'index'])
            ->name('admin.borrowings');

        Route::get('/peminjam/{user}', [AdminBorrowingController::class, 'showUser'])
            ->name('admin.user.show');

        Route::post('/peminjaman/{borrowing}/return', [AdminBorrowingController::class, 'return'])
            ->name('admin.return');

        Route::post('/peminjaman/{id}/approve', [AdminBorrowingController::class, 'approve'])
            ->name('admin.approve');

        Route::post('/validasi-token', [AdminBorrowingController::class, 'validasiToken'])
            ->name('admin.validasi.token');

        Route::post('/admin/anggota/{id}/approve', [UserController::class, 'approve'])
    ->name('anggota.approve');


        // ================= ANGGOTA =================
        Route::get('/admin/anggota', [UserController::class, 'index'])->name('anggota.index');
        Route::get('/admin/anggota/create', [UserController::class, 'create'])->name('anggota.create');
        Route::post('/admin/anggota/store', [UserController::class, 'store'])->name('anggota.store');
        Route::delete('/admin/anggota/{id}', [UserController::class, 'destroy'])->name('anggota.destroy');

        // Edit anggota (pakai AnggotaController)
        Route::get('/admin/anggota/{id}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
        Route::put('/admin/anggota/{id}', [AnggotaController::class, 'update'])->name('anggota.update');


        // ================= LAPORAN =================
        Route::get('/admin/laporan', [LaporanController::class, 'index'])
            ->name('admin.laporan');

        Route::get('/admin/laporan/pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.pdf');
    });


    // ================= ANGGOTA (SISWA) =================
    Route::middleware(['role:anggota'])->group(function () {

        Route::get('/anggota', [BookController::class, 'dashboard'])
            ->name('anggota.dashboard');

        Route::get('/buku/{book}', [BookController::class, 'show'])
            ->name('buku.detail');

        Route::get('/riwayat', [BorrowingController::class, 'index'])
            ->name('riwayat');

        Route::post('/pinjam/{book}', [BorrowingController::class, 'store'])
            ->name('pinjam');

        Route::post('/kembalikan/{borrowing}', [BorrowingController::class, 'return'])
            ->name('kembalikan');
    });

});

require __DIR__.'/auth.php';