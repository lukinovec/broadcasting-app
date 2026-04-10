<?php

use App\Http\Controllers\RegisterTenantController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.identification.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::view('/', 'welcome')->name('home');

        Route::get('/register', fn () => view('tenant.register'))->name('tenant.register');
        Route::post('/register', [RegisterTenantController::class, 'submit'])->name('tenant.register');

        Route::middleware(['auth', 'verified'])->group(function () {
            Route::view('dashboard', 'dashboard')->name('dashboard');
        });
    });
}
