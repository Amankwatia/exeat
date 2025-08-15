<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class SecurityDashboard extends Component
{
    public $layout = 'layouts.app';
    public $activeExeats;
    public $overdueExeats;
    public $todayExeats;
    public $recentLogs;

    public function mount()
    {
        try {
            $this->activeExeats = \App\Models\ExeatRequest::whereIn('status', ['approved', 'departed'])
                ->with(['student', 'house'])
                ->get();

            $this->overdueExeats = \App\Models\ExeatRequest::where('status', 'departed')
                ->where('return_date', '<', now())
                ->with(['student', 'house'])
                ->get();

            $this->todayExeats = \App\Models\ExeatRequest::whereIn('status', ['approved', 'departed'])
                ->whereDate('departure_date', today())
                ->orWhereDate('return_date', today())
                ->with(['student', 'house'])
                ->get();

            $this->recentLogs = \App\Models\ExeatLog::whereIn('action', ['departed', 'returned'])
                ->with(['exeatRequest.student', 'user'])
                ->latest()
                ->take(10)
                ->get();
        } catch (\Exception $e) {
            // Fallback values if there's an error
            $this->activeExeats = collect();
            $this->overdueExeats = collect();
            $this->todayExeats = collect();
            $this->recentLogs = collect();

            session()->flash('flash.banner', 'Error loading dashboard: ' . $e->getMessage());
            session()->flash('flash.bannerStyle', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.dashboard.security-dashboard', [
            'header' => 'Security Dashboard'
        ]);
    }
}
