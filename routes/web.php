<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ExeatRequests\{ListRequests, CreateRequest, ShowRequest};
use App\Livewire\Dashboard\{AdminDashboard, HeadDashboard, HousemasterDashboard, SecurityDashboard};
use App\Livewire\Users\ListUsers;

Route::view('/', 'welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        return match ($role) {
            'administrator' => redirect()->route('admin.dashboard'),
            'head' => redirect()->route('head.dashboard'),
            'assistant_head' => redirect()->route('head.dashboard'),
            'senior_housemaster' => redirect()->route('housemaster.dashboard'),
            'housemaster' => redirect()->route('housemaster.dashboard'),
            'security' => redirect()->route('security.dashboard'),
            default => redirect()->route('housemaster.dashboard'),
        };
    })->name('dashboard');

    // Specific dashboard routes
    Route::get('/dashboard/admin', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/dashboard/head', HeadDashboard::class)->name('head.dashboard');
    Route::get('/dashboard/housemaster', HousemasterDashboard::class)->name('housemaster.dashboard');
    Route::get('/dashboard/security', SecurityDashboard::class)->name('security.dashboard');

    Route::get('/exeat-requests', ListRequests::class)->name('exeat-requests.index');
    Route::get('/exeat-requests/create', CreateRequest::class)->name('exeat-requests.create');
    Route::get('/exeat-requests/{exeatRequest}', ShowRequest::class)->name('exeat-requests.show');

    // User Management Routes
    Route::middleware(['can:manage-users'])->group(function () {
        Route::get('/users', ListUsers::class)->name('users.index');
        Route::get('/users/create', \App\Livewire\Users\CreateUser::class)->name('users.create');
        Route::get('/users/{user}/edit', \App\Livewire\Users\EditUser::class)->name('users.edit');
    });

    // House Management Routes
    Route::middleware(['can:manage-houses'])->group(function () {
        Route::get('/houses', \App\Livewire\Houses\ListHouses::class)->name('houses.index');
        Route::get('/houses/create', \App\Livewire\Houses\CreateHouse::class)->name('houses.create');
        Route::get('/houses/{house}/edit', \App\Livewire\Houses\EditHouse::class)->name('houses.edit');
    });

    // Profile Routes
    Route::get('/profile', \App\Livewire\EditProfile::class)->name('profile.edit');
});

require __DIR__ . '/auth.php';
