<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\SuperAdminController::class, 'dashboard'])->name('dashboard');
    
    // Gedung
    Route::get('/gedung', [App\Http\Controllers\SuperAdminController::class, 'indexGedung'])->name('gedung.index');
    Route::get('/gedung/create', [App\Http\Controllers\SuperAdminController::class, 'createGedung'])->name('gedung.create');
    
    // ATK
    Route::get('/atk', [App\Http\Controllers\SuperAdminController::class, 'indexAtk'])->name('atk.index');
    Route::get('/atk/create', [App\Http\Controllers\SuperAdminController::class, 'createAtk'])->name('atk.create');
    
    // BMN
    Route::get('/bmn', [App\Http\Controllers\SuperAdminController::class, 'indexBmn'])->name('bmn.index');
    Route::get('/bmn/create', [App\Http\Controllers\SuperAdminController::class, 'createBmn'])->name('bmn.create');
    
    // Admin Management Actions
    Route::post('/admin', [App\Http\Controllers\SuperAdminController::class, 'storeAdmin'])->name('admin.store');
    Route::delete('/admin/{user}', [App\Http\Controllers\SuperAdminController::class, 'destroyAdmin'])->name('admin.destroy');
});

// Admin Gedung Routes (READ-ONLY untuk report)
Route::middleware(['auth', 'role:admin-gedung'])->prefix('gedung')->name('gedung.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\GedungController::class, 'dashboard'])->name('dashboard');
    
    // Aktivitas & Jadwal (READ-ONLY)
    Route::get('/aktivitas', [App\Http\Controllers\AktivitasController::class, 'index'])->name('aktivitas.index');
    Route::get('/aktivitas/{jadwal}', [App\Http\Controllers\AktivitasController::class, 'show'])->name('aktivitas.show');
    // REMOVED: updateStatus - admin tidak bisa update
    // ADDED: Approve/Reject data teknis dari karyawan
    Route::post('/aktivitas/{jadwal}/approve', [App\Http\Controllers\AktivitasController::class, 'approveTechnicalData'])->name('aktivitas.approve');
    Route::post('/aktivitas/{jadwal}/reject', [App\Http\Controllers\AktivitasController::class, 'rejectTechnicalData'])->name('aktivitas.reject');
    Route::get('/aktivitas/filter/status', [App\Http\Controllers\AktivitasController::class, 'filterByStatus'])->name('aktivitas.filterByStatus');
    Route::get('/aktivitas/near-due-date', [App\Http\Controllers\AktivitasController::class, 'nearDueDate'])->name('aktivitas.nearDueDate');
    Route::get('/aktivitas/overdue', [App\Http\Controllers\AktivitasController::class, 'overdue'])->name('aktivitas.overdue');
    Route::get('/api/aktivitas/sidebar', [App\Http\Controllers\AktivitasController::class, 'getSidebarData'])->name('aktivitas.sidebarData');
    
    // Pendataan Aset
    Route::get('/aset', [App\Http\Controllers\GedungController::class, 'indexAset'])->name('aset.index');
    Route::get('/aset/create', [App\Http\Controllers\GedungController::class, 'createAset'])->name('aset.create');
    Route::post('/aset', [App\Http\Controllers\GedungController::class, 'storeAset'])->name('aset.store');
    Route::get('/aset/{aset}/edit', [App\Http\Controllers\GedungController::class, 'editAset'])->name('aset.edit');
    Route::put('/aset/{aset}', [App\Http\Controllers\GedungController::class, 'updateAset'])->name('aset.update');
    Route::delete('/aset/{aset}', [App\Http\Controllers\GedungController::class, 'destroyAset'])->name('aset.destroy');
    
    // Aktivitas Perawatan
    Route::get('/perawatan', [App\Http\Controllers\GedungController::class, 'indexPerawatan'])->name('perawatan.index');
    Route::get('/perawatan/create', [App\Http\Controllers\GedungController::class, 'createPerawatan'])->name('perawatan.create');
    Route::post('/perawatan', [App\Http\Controllers\GedungController::class, 'storePerawatan'])->name('perawatan.store');
    Route::get('/perawatan/{perawatan}/edit', [App\Http\Controllers\GedungController::class, 'editPerawatan'])->name('perawatan.edit');
    Route::put('/perawatan/{perawatan}', [App\Http\Controllers\GedungController::class, 'updatePerawatan'])->name('perawatan.update');
    Route::delete('/perawatan/{perawatan}', [App\Http\Controllers\GedungController::class, 'destroyPerawatan'])->name('perawatan.destroy');
    
    // Jadwal Aktivitas
    Route::get('/jadwal', [App\Http\Controllers\GedungController::class, 'indexJadwal'])->name('jadwal.index');
    Route::get('/jadwal/create', [App\Http\Controllers\GedungController::class, 'createJadwal'])->name('jadwal.create');
    Route::post('/jadwal', [App\Http\Controllers\GedungController::class, 'storeJadwal'])->name('jadwal.store');
    Route::get('/jadwal/{jadwal}/edit', [App\Http\Controllers\GedungController::class, 'editJadwal'])->name('jadwal.edit');
    Route::put('/jadwal/{jadwal}', [App\Http\Controllers\GedungController::class, 'updateJadwal'])->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', [App\Http\Controllers\GedungController::class, 'destroyJadwal'])->name('jadwal.destroy');
});

// Karyawan Gedung Routes (Untuk INPUT data teknis)
Route::middleware(['auth', 'role:karyawan-gedung'])->prefix('karyawan/gedung')->name('karyawan.gedung.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\KaryawanGedungController::class, 'dashboard'])->name('dashboard');
    
    // Aktivitas - Input Data Teknis
    Route::get('/aktivitas', [App\Http\Controllers\KaryawanGedungController::class, 'index'])->name('aktivitas.index');
    Route::get('/aktivitas/{jadwal}', [App\Http\Controllers\KaryawanGedungController::class, 'show'])->name('aktivitas.show');
    Route::post('/aktivitas/{jadwal}/start', [App\Http\Controllers\KaryawanGedungController::class, 'startWork'])->name('aktivitas.start');
    Route::put('/aktivitas/{jadwal}/technical', [App\Http\Controllers\KaryawanGedungController::class, 'updateTechnicalData'])->name('aktivitas.updateTechnical');
    
    // Tindakan Lanjutan - Follow-up perbaikan
    Route::get('/tindak-lanjut', [App\Http\Controllers\TindakLanjutController::class, 'allIndex'])->name('tindak-lanjut.allIndex');
    Route::post('/tindak-lanjut/{jadwal}', [App\Http\Controllers\TindakLanjutController::class, 'store'])->name('tindak-lanjut.store');
    Route::get('/aktivitas/{jadwal}/tindak-lanjut', [App\Http\Controllers\TindakLanjutController::class, 'index'])->name('tindak-lanjut.index');
    Route::post('/aktivitas/{jadwal}/tindak-lanjut', [App\Http\Controllers\TindakLanjutController::class, 'store'])->name('tindak-lanjut.storeDetail');
    Route::put('/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}', [App\Http\Controllers\TindakLanjutController::class, 'update'])->name('tindak-lanjut.update');
    Route::delete('/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}', [App\Http\Controllers\TindakLanjutController::class, 'destroy'])->name('tindak-lanjut.destroy');
    Route::get('/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}/edit', [App\Http\Controllers\TindakLanjutController::class, 'edit'])->name('tindak-lanjut.edit');
    
    // Riwayat Perawatan - History perawatan aset
    Route::get('/riwayat-perawatan', [App\Http\Controllers\RiwayatPerawatanController::class, 'index'])->name('riwayat-perawatan.index');
    Route::post('/riwayat-perawatan', [App\Http\Controllers\RiwayatPerawatanController::class, 'store'])->name('riwayat-perawatan.store');
    Route::patch('/riwayat-perawatan/{tindakLanjut}', [App\Http\Controllers\RiwayatPerawatanController::class, 'update'])->name('riwayat-perawatan.update');
    Route::delete('/riwayat-perawatan/{tindakLanjut}', [App\Http\Controllers\RiwayatPerawatanController::class, 'destroy'])->name('riwayat-perawatan.destroy');
    Route::get('/riwayat-perawatan/export/pdf', [App\Http\Controllers\RiwayatPerawatanController::class, 'exportPDF'])->name('riwayat-perawatan.export');
});
// Admin ATK Routes
Route::middleware(['auth', 'role:admin-atk'])->prefix('atk')->name('atk.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AtkController::class, 'dashboard'])->name('dashboard');
    Route::get('/master', [App\Http\Controllers\Atk_MasterController::class, 'index'])->name('master.index');
    Route::get('/master/create', [App\Http\Controllers\Atk_MasterController::class, 'create'])->name('master.create');
    Route::post('/master', [App\Http\Controllers\Atk_MasterController::class, 'store'])->name('master.store');
    Route::get('/master/{id}/edit', [App\Http\Controllers\Atk_MasterController::class, 'edit'])->name('master.edit');
    Route::put('/master/{id}', [App\Http\Controllers\Atk_MasterController::class, 'update'])->name('master.update');
    Route::delete('/master/{id}', [App\Http\Controllers\Atk_MasterController::class, 'destroy'])->name('master.destroy');

    Route::get('/jenis', [App\Http\Controllers\Atk_ItemTypeController::class, 'index'])->name('jenis.index');
    Route::get('/jenis/create', [App\Http\Controllers\Atk_ItemTypeController::class, 'create'])->name('jenis.create');
    Route::post('/jenis', [App\Http\Controllers\Atk_ItemTypeController::class, 'store'])->name('jenis.store');
    Route::get('/jenis/{id}/edit', [App\Http\Controllers\Atk_ItemTypeController::class, 'edit'])->name('jenis.edit');
    Route::put('/jenis/{id}', [App\Http\Controllers\Atk_ItemTypeController::class, 'update'])->name('jenis.update');
    Route::delete('/jenis/{id}', [App\Http\Controllers\Atk_ItemTypeController::class, 'destroy'])->name('jenis.destroy');
});
