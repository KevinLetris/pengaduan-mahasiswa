<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriPengaduanController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $user = Auth::user();
    $query = Pengaduan::query();

    if ($user->role === 'mahasiswa') {
        $query->where('user_id', $user->id);
    }

    $total = (clone $query)->count();
    $menunggu = (clone $query)->where('status', 'Menunggu')->count();
    $diproses = (clone $query)->where('status', 'Diproses')->count();
    $selesai = (clone $query)->where('status', 'Selesai')->count();
    $ditolak = (clone $query)->where('status', 'Ditolak')->count();

    return view('dashboard', compact(
        'total',
        'menunggu',
        'diproses',
        'selesai',
        'ditolak'
    ));
})->middleware('auth')->name('dashboard');


Route::middleware('auth')->group(function () {

    // Pengaduan: akses semua role, pembatasan detail di controller
    Route::resource('pengaduan', PengaduanController::class)
        ->except(['show']);

    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])
        ->name('pengaduan.show');

    // Perubahan status hanya Admin dan Petugas
    Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])
        ->middleware('role:admin,petugas')
        ->name('pengaduan.status');

    // Tanggapan hanya Admin dan Petugas
    Route::post('/pengaduan/{pengaduan}/tanggapan', [TanggapanController::class, 'store'])
        ->middleware('role:admin,petugas')
        ->name('tanggapan.store');


    // Kategori hanya Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('kategori', KategoriPengaduanController::class)
            ->except(['show']);

        // Manajemen pengguna hanya Admin
        Route::resource('pengguna', UserController::class)
            ->except(['show']);

        // Laporan hanya Admin
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
            ->name('laporan.pdf');
    });


    // Profil dapat diakses semua pengguna yang login
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';
