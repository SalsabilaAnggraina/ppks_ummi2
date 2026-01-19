<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\UserController;
use App\Models\Pengurus;
use App\Models\Artikel;
use App\Models\Setting;

Route::get('/', function () {
    $pengurus = Pengurus::where('status', 'aktif')->get();
    $artikel = Artikel::latest()->get();
    $nomor_hp = Setting::where('key', 'nomor_hp')->first();

    return view('welcome', compact('pengurus', 'artikel', 'nomor_hp'));
});

Route::get('/artikel/{id}', function ($id) {
    $artikel = App\Models\Artikel::findOrFail($id);
    return view('artikel_detail', compact('artikel'));
})->name('artikel.detail');

// Grup Admin (Hanya bisa diakses jika sudah login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Pengurus
    Route::resource('admin/pengurus', PengurusController::class)->names([
        'index'   => 'admin.pengurus',
        'create'  => 'admin.pengurus.create',
        'store'   => 'admin.pengurus.store',
        'edit'    => 'admin.pengurus.edit',
        'update'  => 'admin.pengurus.update',
        'destroy' => 'admin.pengurus.destroy',
    ]);
    Route::put('/admin/pengurus/{id}/restore', [App\Http\Controllers\PengurusController::class, 'restore'])->name('admin.pengurus.restore');
    // Route menu lainnya (sementara return view)
    Route::resource('admin/artikel', ArtikelController::class)->names([
        'index'   => 'admin.artikel',
        'create'  => 'admin.artikel.create',
        'store'   => 'admin.artikel.store',
        'edit'    => 'admin.artikel.edit',
        'update'  => 'admin.artikel.update',
        'destroy' => 'admin.artikel.destroy',
    ]);

    Route::get('/admin/kontak', [SettingController::class, 'index'])->name('admin.kontak');
Route::post('/admin/kontak', [SettingController::class, 'updateKontak'])->name('admin.kontak.update');

    Route::get('/admin/setting', [SettingController::class, 'settingView'])->name('admin.setting');
    Route::post('/admin/setting/password', [SettingController::class, 'updatePassword'])->name('admin.password.update');

    Route::get('/admin/panduan', function () {
        return view('admin.panduan'); // Langsung panggil nama filenya
    })->name('admin.panduan');
});

    Route::get('/', [UserController::class, 'index'])->name('user.beranda');
    Route::get('/edukasi', [UserController::class, 'edukasi'])->name('user.edukasi');
    Route::get('/struktur', [UserController::class, 'struktur'])->name('user.struktur');
    Route::get('/artikel/{id}', [UserController::class, 'detail'])->name('artikel.detail');

require __DIR__.'/auth.php';