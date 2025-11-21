<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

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

// Admin Gedung Routes
Route::middleware(['auth', 'role:admin-gedung'])->prefix('gedung')->name('gedung.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\GedungController::class, 'dashboard'])->name('dashboard');
    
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
});