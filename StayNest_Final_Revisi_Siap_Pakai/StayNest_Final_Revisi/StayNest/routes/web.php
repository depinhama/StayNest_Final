<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\BookingSurveyController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardPemilikController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\LaporanPenyewaanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengajuanSewaController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\PropertiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UnitPublicController;
use App\Http\Controllers\VerifikasiPemilikController;
use Illuminate\Support\Facades\Route;

// Public routes — bisa diakses pengunjung tanpa login
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/unit', [UnitPublicController::class, 'index'])->name('unit.index');
Route::get('/unit/{unit}', [UnitPublicController::class, 'show'])->name('unit.show');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('dashboard-admin.index'),
        'pemilik' => redirect()->route('dashboard-pemilik.index'),
        default => redirect()->route('pengajuan-sewa.index'),
    };
})->middleware('auth')->name('dashboard');

// Routes yang butuh login — ajukan sewa, booking survey, riwayat, verifikasi, dashboard pemilik
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pembayaran mandiri oleh penyewa setelah pengajuan disetujui.
    Route::get('/pengajuan-sewa/{pengajuanSewa}/pembayaran', [PembayaranController::class, 'submitForm'])->name('pembayaran.submit-form');
    Route::post('/pengajuan-sewa/{pengajuanSewa}/pembayaran', [PembayaranController::class, 'submit'])->name('pembayaran.submit');
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'proof'])->name('pembayaran.proof');

    // Ajukan Sewa (penyewa)
    Route::get('/unit/{unit}/pengajuan-sewa', [PengajuanSewaController::class, 'create'])->name('pengajuan-sewa.create');
    Route::post('/unit/{unit}/pengajuan-sewa', [PengajuanSewaController::class, 'store'])->name('pengajuan-sewa.store');
    Route::get('/pengajuan-sewa', [PengajuanSewaController::class, 'index'])->name('pengajuan-sewa.index');
    Route::get('/pengajuan-sewa/{pengajuanSewa}', [PengajuanSewaController::class, 'show'])->name('pengajuan-sewa.show');
    Route::patch('/pengajuan-sewa/{pengajuanSewa}/cancel', [PengajuanSewaController::class, 'cancel'])->name('pengajuan-sewa.cancel');
    Route::patch('/pengajuan-sewa/{pengajuanSewa}/status', [PengajuanSewaController::class, 'updateStatus'])->name('pengajuan-sewa.update-status');

    // Booking Survey (penyewa) — independen dari Ajukan Sewa
    Route::get('/unit/{unit}/booking-survey', [BookingSurveyController::class, 'create'])->name('booking-survey.create');
    Route::post('/unit/{unit}/booking-survey', [BookingSurveyController::class, 'store'])->name('booking-survey.store');
    Route::get('/booking-survey', [BookingSurveyController::class, 'index'])->name('booking-survey.index');
    Route::get('/booking-survey/{bookingSurvey}', [BookingSurveyController::class, 'show'])->name('booking-survey.show');
    Route::patch('/booking-survey/{bookingSurvey}/cancel', [BookingSurveyController::class, 'cancel'])->name('booking-survey.cancel');
    Route::patch('/booking-survey/{bookingSurvey}/status', [BookingSurveyController::class, 'updateStatus'])->name('booking-survey.update-status');

    // Dashboard Pemilik — index & verifikasi harus tetap bisa diakses meski belum terverifikasi
    Route::prefix('dashboard-pemilik')->name('dashboard-pemilik.')->middleware('role:pemilik')->group(function () {
        Route::get('/', [DashboardPemilikController::class, 'index'])->name('index');

        Route::get('/verifikasi', [VerifikasiPemilikController::class, 'create'])->name('verifikasi.create');
        Route::post('/verifikasi', [VerifikasiPemilikController::class, 'store'])->name('verifikasi.store');

        Route::get('/pengajuan-sewa', [PengajuanSewaController::class, 'ownerIndex'])->name('pengajuan-sewa.index');
        Route::get('/booking-survey', [BookingSurveyController::class, 'ownerIndex'])->name('booking-survey.index');

        // Kelola Properti & Unit — wajib pemilik terverifikasi untuk create/update/delete
        Route::get('/properti', [PropertiController::class, 'index'])->name('properti.index');
        Route::get('/properti/{properti}/units', [UnitController::class, 'index'])->name('properti.units.index');

        Route::middleware('verified-owner')->group(function () {
            Route::get('/properti/create', [PropertiController::class, 'create'])->name('properti.create');
            Route::post('/properti', [PropertiController::class, 'store'])->name('properti.store');
            Route::get('/properti/{properti}/edit', [PropertiController::class, 'edit'])->name('properti.edit');
            Route::put('/properti/{properti}', [PropertiController::class, 'update'])->name('properti.update');
            Route::delete('/properti/{properti}', [PropertiController::class, 'destroy'])->name('properti.destroy');

            Route::get('/properti/{properti}/units/create', [UnitController::class, 'create'])->name('properti.units.create');
            Route::post('/properti/{properti}/units', [UnitController::class, 'store'])->name('properti.units.store');
            Route::get('/properti/{properti}/units/{unit}/edit', [UnitController::class, 'edit'])->name('properti.units.edit');
            Route::put('/properti/{properti}/units/{unit}', [UnitController::class, 'update'])->name('properti.units.update');
            Route::delete('/properti/{properti}/units/{unit}', [UnitController::class, 'destroy'])->name('properti.units.destroy');
        });

        // Fitur khusus Pemilik: pengeluaran, laporan keuangan, akun admin, log aktivitas, pengaturan
        Route::middleware('role:pemilik')->group(function () {
            Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
            Route::get('/pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
            Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
            Route::get('/pengeluaran/{pengeluaran}/edit', [PengeluaranController::class, 'edit'])->name('pengeluaran.edit');
            Route::put('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
            Route::delete('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');

            Route::get('/laporan/keuangan', [LaporanKeuanganController::class, 'index'])->name('laporan-keuangan.index');

            Route::get('/admin-account', [AdminAccountController::class, 'index'])->name('admin-account.index');
            Route::get('/admin-account/create', [AdminAccountController::class, 'create'])->name('admin-account.create');
            Route::post('/admin-account', [AdminAccountController::class, 'store'])->name('admin-account.store');
            Route::get('/admin-account/{adminAccount}/edit', [AdminAccountController::class, 'edit'])->name('admin-account.edit');
            Route::put('/admin-account/{adminAccount}', [AdminAccountController::class, 'update'])->name('admin-account.update');
            Route::delete('/admin-account/{adminAccount}', [AdminAccountController::class, 'destroy'])->name('admin-account.destroy');

            Route::get('/aktivitas', [ActivityLogController::class, 'index'])->name('aktivitas.index');

            Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
            Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        });
    });

    // Dashboard Admin — staf operasional
    Route::prefix('dashboard-admin')->name('dashboard-admin.')->middleware('role:admin')->group(function () {
        Route::get('/', [DashboardAdminController::class, 'index'])->name('index');
        Route::get('/pengajuan-sewa', [PengajuanSewaController::class, 'ownerIndex'])->name('pengajuan-sewa.index');
    });

    // Fitur bersama Pemilik & Admin — data penyewa, pembayaran, laporan penyewaan, status kamar
    Route::prefix('kelola')->name('kelola.')->middleware('role:pemilik,admin')->group(function () {
        Route::get('/penyewa', [PenyewaController::class, 'index'])->name('penyewa.index');
        Route::get('/penyewa/{penyewa}', [PenyewaController::class, 'show'])->name('penyewa.show');

        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::get('/pengajuan-sewa/{pengajuanSewa}/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
        Route::post('/pengajuan-sewa/{pengajuanSewa}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

        Route::get('/laporan/penyewaan', [LaporanPenyewaanController::class, 'index'])->name('laporan-penyewaan.index');
        Route::get('/laporan/penyewaan/cetak', [LaporanPenyewaanController::class, 'cetakPdf'])->name('laporan-penyewaan.cetak');

        Route::patch('/kamar/{unit}/status', [UnitController::class, 'updateStatus'])->name('kamar.update-status');
        Route::patch('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verify'])->name('pembayaran.verify');
    });
});

require __DIR__.'/auth.php';
