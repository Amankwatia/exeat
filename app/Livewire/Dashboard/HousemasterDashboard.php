<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class HousemasterDashboard extends Component
{
    public $layout = 'layouts.app';
    public $totalStudents;
    public $pendingExeats;
    public $activeExeats;
    public $recentExeats;

    public function mount()
    {
        $user = auth()->user();

        try {
            // Senior housemasters see data from all houses
            if ($user->role === 'senior_housemaster') {
                $this->totalStudents = \App\Models\User::where('role', 'student')->count();
                $this->pendingExeats = \App\Models\ExeatRequest::where('status', 'pending')->count();
                $this->activeExeats = \App\Models\ExeatRequest::whereIn('status', ['approved', 'departed'])->count();
                $this->recentExeats = \App\Models\ExeatRequest::with(['student', 'house'])
                    ->latest()
                    ->take(10)
                    ->get();
                return;
            }

            // Regular housemasters see data only from their assigned house
            // Check if the user has a house assigned
            if (!$user->house_id) {
                session()->flash('flash.banner', 'You are not assigned to any house. Please contact the administrator.');
                session()->flash('flash.bannerStyle', 'danger');
                $this->totalStudents = 0;
                $this->pendingExeats = 0;
                $this->activeExeats = 0;
                $this->recentExeats = collect();
                return;
            }

            $house = $user->house;

            // Check if the house exists
            if (!$house) {
                session()->flash('flash.banner', 'Your assigned house could not be found. Please contact the administrator.');
                session()->flash('flash.bannerStyle', 'danger');
                $this->totalStudents = 0;
                $this->pendingExeats = 0;
                $this->activeExeats = 0;
                $this->recentExeats = collect();
                return;
            }

            $this->totalStudents = $house->students()->count();
            $this->pendingExeats = $house->exeatRequests()->where('status', 'pending')->count();
            $this->activeExeats = $house->exeatRequests()->whereIn('status', ['approved', 'departed'])->count();
            $this->recentExeats = $house->exeatRequests()
                ->with(['student'])
                ->latest()
                ->take(10)
                ->get();

        } catch (\Exception $e) {
            session()->flash('flash.banner', 'Error loading dashboard data: ' . $e->getMessage());
            session()->flash('flash.bannerStyle', 'danger');
            $this->totalStudents = 0;
            $this->pendingExeats = 0;
            $this->activeExeats = 0;
            $this->recentExeats = collect();
        }
    }

    public function render()
    {
        return view('livewire.dashboard.housemaster-dashboard', [
            'header' => 'Housemaster Dashboard'
        ]);
    }
}
