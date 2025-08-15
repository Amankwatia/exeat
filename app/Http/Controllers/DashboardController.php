<?php

namespace App\Http\Controllers;

use App\Livewire\Dashboard\AdminDashboard;
use App\Livewire\Dashboard\HousemasterDashboard;
use App\Livewire\Dashboard\SecurityDashboard;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        return view('dashboard', [
            'header' => ucfirst($role) . ' Dashboard',
            'livewire' => match ($role) {
                'administrator' => AdminDashboard::class,
                'security' => SecurityDashboard::class,
                default => HousemasterDashboard::class,
            }
        ]);
    }
}
