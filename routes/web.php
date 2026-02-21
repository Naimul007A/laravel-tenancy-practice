<?php

use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return "Welcome to the central domain. <a href='" . route('create-tenant') . "'>Create Tenant</a>";
        })->name('home');
        Route::get('/create-tenant', function () {
            $tenant     = new \App\Models\Tenant();
            $tenant->id = 'store_101';
            $tenant->setInternal('db_name', 'tenancy_pod_1');
            $tenant->save();
            $tenant->domains()->create(['domain' => 'store101.laravel-tenancy.test']);
            return 'Tenant created';
        })->name('create-tenant');

        Route::view('dashboard', 'dashboard')
            ->middleware(['auth', 'verified'])
            ->name('dashboard');

        require __DIR__ . '/settings.php';
    });
}
