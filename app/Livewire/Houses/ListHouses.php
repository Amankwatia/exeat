<?php

namespace App\Livewire\Houses;

use App\Models\House;
use Livewire\Component;
use Livewire\WithPagination;

class ListHouses extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $houses = House::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->withCount(['students'])
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.houses.list-houses', [
            'houses' => $houses,
        ]);
    }
}
