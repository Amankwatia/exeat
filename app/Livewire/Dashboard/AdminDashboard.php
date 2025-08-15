<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class AdminDashboard extends Component
{
    public $layout = 'layouts.app';

    public $totalUsers;
    public $totalHouses;
    public $totalExeats;
    public $pendingExeats;
    public $recentExeats;

    public function mount()
    {
        try {
            $this->totalUsers = \App\Models\User::count();
            $this->totalHouses = \App\Models\House::count();
            $this->totalExeats = \App\Models\ExeatRequest::count();
            $this->pendingExeats = \App\Models\ExeatRequest::where('status', 'pending')->count();
            $this->recentExeats = \App\Models\ExeatRequest::with(['student', 'house', 'securityOfficer'])
                ->latest()
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            // Fallback values if there's an error
            $this->totalUsers = 0;
            $this->totalHouses = 0;
            $this->totalExeats = 0;
            $this->pendingExeats = 0;
            $this->recentExeats = collect();

            session()->flash('flash.banner', 'Error loading dashboard: ' . $e->getMessage());
            session()->flash('flash.bannerStyle', 'danger');
        }
    }



    public function render()
    {
        return view('livewire.dashboard.admin-dashboard', [
            'header' => 'Administrator Dashboard'
        ]);
    }
}
