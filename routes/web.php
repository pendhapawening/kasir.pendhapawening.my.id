<?php

use App\Livewire\Forms\Auth\RegisterTenantForm;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'pages/welcome');

Route::view('/offline', 'offline');

Route::get('/serviceworker.js', function () {
    return response()->file(public_path('serviceworker.js'))
        ->header('Content-Type', 'application/javascript');
});

Route::get('/auth/register', RegisterTenantForm::class)
    ->name('auth.register');

Route::middleware([
    'web',
])
    ->prefix('admin')
    ->group(function () {
        //
    });

// Rute sementara untuk membuat symlink storage di cPanel tanpa terminal
Route::get('/setup-storage-link', function () {
    try {
        Artisan::call('storage:link');
        return 'Storage Link berhasil dibuat! Silakan hapus rute ini setelah selesai.';
    } catch (\Exception $e) {
        return 'Gagal membuat storage link: ' . $e->getMessage();
    }
});

// Rute cek PHP (akses via domain-anda.com/check-php)
Route::get('/check-php', function () {
    return phpinfo();
});

// Rute untuk mengecek apakah config sudah terbaca (Hapus nanti)
Route::get('/check-config', function () {
    return [
        'APP_KEY' => config('app.key'),
        'DB_CONNECTION' => config('database.default'),
        'Environment' => app()->environment(),
    ];
});
