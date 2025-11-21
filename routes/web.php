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
    
    // ATK
    Route::get('/atk', [App\Http\Controllers\SuperAdminController::class, 'indexAtk'])->name('atk.index');
    
    // BMN
    Route::get('/bmn', [App\Http\Controllers\SuperAdminController::class, 'indexBmn'])->name('bmn.index');
    
    // Admin Management Actions
    Route::post('/admin', [App\Http\Controllers\SuperAdminController::class, 'storeAdmin'])->name('admin.store');
    Route::delete('/admin/{user}', [App\Http\Controllers\SuperAdminController::class, 'destroyAdmin'])->name('admin.destroy');
});