<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    Middleware\InitializeTenancyByPath::class,
    Middleware\ScopeSessions::class,
])->prefix('{tenant}')->name('tenant.')->group(function () {
    Route::view('/home', 'welcome')->name('home');

    Route::group([
        'namespace' => 'Laravel\Fortify\Http\Controllers',
        'domain' => config('fortify.domain', null),
        'prefix' => config('fortify.prefix'),
    ], base_path('vendor/laravel/fortify/routes/routes.php'));

    Route::get('/', function () {
        return 'This is your multi-tenant application. The id of the current tenant is ' . tenant('id') . "\n";
    });

    Route::get('/broadcast', function () {
        auth()->login(User::first() ?? User::factory()->create());

        event(new \App\Events\TestingEvent('broadcast route (tenant: ' . tenant('id') . ')'));
        return view('testing');
    });

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::view('dashboard', 'dashboard')->name('dashboard');
    });

    require __DIR__.'/settings.php';
});
