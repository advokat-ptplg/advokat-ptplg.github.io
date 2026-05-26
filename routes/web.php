<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppsController;
use App\Http\Controllers\PermohonanController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Rute yang bisa diakses tanpa login (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'loginProses']);
});

// Rute yang WAJIB login (Auth)
Route::middleware('auth')->group(function () {
    
    // Logout harus di dalam sini
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rute untuk User (Advokat)
    Route::middleware('role:user')->group(function () {
        Route::get('/index', [AppsController::class, 'index'])->name('user.index');
        Route::get('/permohonan', [AppsController::class, 'permohonanView'])->name('permohonan.view');
        //Route::post('/permohonan/store', [AppsController::class, 'storeUser'])->name('permohonan.store');
        Route::post('/permohonan', [AppsController::class, 'addPermohonan'])->name('permohonan.store');
        Route::put('/permohonan/user-update/{encryptedNoSurat}', [AppsController::class, 'updatePermohonan'])
        ->name('permohonan.update.user');
        // Route khusus untuk Advokat (User) mengedit permohonannya sendiri
        Route::put('/permohonan/update/{id}', [AppsController::class, 'updatePermohonanUser'])
            ->name('permohonan.user_update');
    });        

    // Rute untuk superadmin
    Route::middleware('role:superadmin')->group(function () {
        Route::get('/dashboard', [AppsController::class, 'dashboard'])->name('dashboard');
        Route::get('/penyumpahan', [AppsController::class, 'penyumpahan'])->name('penyumpahan');
        Route::put('/admin/permohonan/verify/{encryptedNoSurat}', [AppsController::class, 'updatePermohonan'])
        ->name('permohonan.update.admin')
        ->where('encryptedNoSurat', '.*');
        
        Route::get('/user', [AppsController::class, 'user'])->name('admin.user.list');
        
        Route::get('/master-user', [AppsController::class, 'userIndex'])->name('admin.user.index');
        Route::post('/tambah-user', [AppsController::class, 'storeUser'])->name('admin.user.store');
        // Jika ini untuk pendaftaran advokat:
        Route::post('/tambah-pengguna-advokat', [AppsController::class, 'storePengguna'])->name('advokat.store');
        
        Route::put('/update-user/{id}', [AppsController::class, 'updateUser'])->name('admin.user.update');
        Route::get('/user/toggle/{id}', [AppsController::class, 'toggleUserStatus'])->name('user.toggle');
        Route::delete('/delete-user/{id}', [AppsController::class, 'deleteUser'])->name('admin.user.delete');
    });

    // route operator
    Route::middleware('role:operator')->group(function () {
        Route::get('/operator/permohonan', [PermohonanController::class, 'operatorIndex'])->name('opr.permohonan');
        Route::put('/operator/permohonan/verifikasi/{id}', [PermohonanController::class, 'verifikasi'])->name('opr.verifikasi');    
        
        // Halaman BA Penyumpahan
        Route::get('/operator/berita_acara', [PermohonanController::class, 'berita_acara'])->name('berita_acara');
    
        // Proses Penetapan Grup & Upload Individu
        Route::post('/operator/ba/tetapkan-tanggal', [PermohonanController::class, 'tglPenyumpahan'])->name('ba.tetapkan_tgl');
        Route::put('/operator/ba/upload/{id}', [PermohonanController::class, 'uploadBA'])->name('ba.upload');
    });

    Route::get('/notifications/read/{id}', [AppsController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/fonnte-callback', [\App\Http\Controllers\FonnteController::class, 'handleCallback']);
});
