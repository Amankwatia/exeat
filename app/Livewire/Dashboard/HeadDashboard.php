<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class HeadDashboard extends Component
{
    public $layout = 'layouts.app';
    public $totalExeats;
    public $pendingExeats;
    public $activeExeats;
    public $recentExeats;

    public function mount()
    {
        try {
            $this->totalExeats = \App\Models\ExeatRequest::count();
            $this->pendingExeats = \App\Models\ExeatRequest::where('status', 'pending')->count();
            $this->activeExeats = \App\Models\ExeatRequest::whereIn('status', ['approved', 'departed'])->count();
            $this->recentExeats = \App\Models\ExeatRequest::with(['student', 'house'])
                ->latest()
                ->take(10)
                ->get();
        } catch (\Exception $e) {
            // Fallback values if there's an error
            $this->totalExeats = 0;
            $this->pendingExeats = 0;
            $this->activeExeats = 0;
            $this->recentExeats = collect();

            session()->flash('flash.banner', 'Error loading dashboard: ' . $e->getMessage());
            session()->flash('flash.bannerStyle', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.dashboard.head-dashboard', [
            'header' => 'Head Dashboard'
        ]);
    }
}
