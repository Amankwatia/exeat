<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Dashboard\{AdminDashboard, HousemasterDashboard, SecurityDashboard};

class DashboardComponent extends Component
{
    public $layout = 'layouts.app';

    public function mount()
    {
        $role = auth()->user()->role;

        // Redirect to the appropriate dashboard based on role
        $redirectUrl = match ($role) {
            'administrator' => '/dashboard/admin',
            'security' => '/dashboard/security',
            default => '/dashboard/housemaster',
        };

        return redirect($redirectUrl);
    }

    public function render()
    {
        // This should not be reached due to redirect in mount
        return view('dashboard', ['header' => 'Loading...']);
    }
}
