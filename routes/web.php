<?php

use App\Http\Controllers\{AlatController, AuthController, DashboardController, KatalogController,
    KategoriController, LaporanController, LogAktivitasController, PeminjamanController,
    PengembalianController, UserController};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->role . '.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Route::get('/login', [AuthController::class, 'showLogin']);
//     Route::post('/login', [AuthController::class, 'login'])->name('post.login');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    foreach (['admin', 'petugas', 'peminjam'] as $role) {
        Route::get("/$role/dashboard", [DashboardController::class, 'index'])
            ->middleware("role:$role")->name("$role.dashboard");
    }

    // ADMIN
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::patch('/users/{user}/nonaktifkan', [UserController::class, 'nonaktifkan'])->name('users.nonaktifkan');
        Route::resource('kategori', KategoriController::class)->except('show');
        Route::resource('alat', AlatController::class)->except('show');
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.index');
    });
    Route::middleware('role:admin')->group(function () {
        Route::resource('peminjaman', PeminjamanController::class)->only('edit', 'update', 'destroy');
        Route::resource('pengembalian', PengembalianController::class)->only('edit', 'update', 'destroy');
    });

    // PEMINJAM & ADMIN (di atas rute peminjaman/{peminjaman})
    Route::middleware('role:peminjam,admin')->group(function () {
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('/peminjaman/{peminjaman}/batal', [PeminjamanController::class, 'batal'])->name('peminjaman.batal');
        Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
        Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
    });

    // PEMINJAM
    Route::middleware('role:peminjam')->group(function () {
        Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
        Route::get('/katalog/{alat}', [KatalogController::class, 'show'])->name('katalog.show');
    });

    // SEMUA PERAN
    Route::middleware('role:admin,petugas,peminjam')->group(function () {
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    });

    // PETUGAS
    Route::middleware('role:petugas')->group(function () {
        Route::post('/peminjaman/{peminjaman}/putuskan', [PeminjamanController::class, 'putuskan'])->name('peminjaman.putuskan');
        Route::post('/peminjaman/{peminjaman}/serahkan', [PeminjamanController::class, 'serahkan'])->name('peminjaman.serahkan');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });
    Route::middleware('role:petugas,admin')->group(function () {
        Route::get('/pengembalian/{pengembalian}/verifikasi', [PengembalianController::class, 'formVerifikasi'])->name('pengembalian.verifikasi');
        Route::post('/pengembalian/{pengembalian}/verifikasi', [PengembalianController::class, 'verifikasi']);
    });
});
