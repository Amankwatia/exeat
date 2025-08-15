<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ListUsers extends Component
{
    use WithPagination;

    public $layout = 'layouts.app';

    public $search = '';
    public $role = '';
    public $houseId = '';
    public $userToDelete = null;
    public $showDeleteModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'role' => ['except' => ''],
        'houseId' => ['except' => ''],
    ];

    public function updated($propertyName)
    {
        $this->resetPage();
    }

    public function confirmDelete($userId)
    {
        $this->userToDelete = User::find($userId);
        $this->showDeleteModal = true;
    }

    public function deleteUser()
    {
        if ($this->userToDelete) {
            try {
                // Check if user is a housemaster and remove them from house
                if ($this->userToDelete->role === 'housemaster') {
                    \App\Models\House::where('housemaster_id', $this->userToDelete->id)
                        ->update(['housemaster_id' => null]);
                }

                // Delete the user
                $this->userToDelete->delete();

                session()->flash('flash.banner', 'User deleted successfully.');
                session()->flash('flash.bannerStyle', 'success');

                $this->resetPage();
            } catch (\Exception $e) {
                session()->flash('flash.banner', 'Error deleting user: ' . $e->getMessage());
                session()->flash('flash.bannerStyle', 'danger');
            }
        }

        $this->userToDelete = null;
        $this->showDeleteModal = false;
    }

    public function cancelDelete()
    {
        $this->userToDelete = null;
        $this->showDeleteModal = false;
    }

    public function render()
    {
        $users = User::query()
            ->with('house') // Eager load house relationship
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhereHas('house', function ($houseQuery) {
                            $houseQuery->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->role, function ($query) {
                $query->where('role', $this->role);
            })
            ->when($this->houseId, function ($query) {
                $query->where('house_id', $this->houseId);
            })
            ->orderBy('name')
            ->paginate(10);

        $houses = \App\Models\House::orderBy('name')->get();

        return view('livewire.users.list-users', [
            'users' => $users,
            'houses' => $houses,
        ]);
    }
}
