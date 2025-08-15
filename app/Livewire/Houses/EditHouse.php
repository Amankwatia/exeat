<?php

namespace App\Livewire\Houses;

use App\Models\House;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class EditHouse extends Component
{
    public House $house;
    public $name = '';
    public $capacity = null;

    public function mount(House $house)
    {
        $this->house = $house;
        $this->name = $house->name;
        $this->capacity = $house->capacity;
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:houses,name,' . $this->house->id,
            'capacity' => 'required|integer|min:1',
        ];
    }

    protected $messages = [
        'name.required' => 'The house name is required.',
        'name.unique' => 'This house name is already taken.',
        'capacity.required' => 'The capacity is required.',
        'capacity.integer' => 'The capacity must be a number.',
        'capacity.min' => 'The capacity must be at least 1.',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        try {
            $this->validate();

            $this->house->update([
                'name' => $this->name,
                'capacity' => $this->capacity,
            ]);

            session()->flash('flash.banner', 'House updated successfully.');
            session()->flash('flash.bannerStyle', 'success');

            return redirect()->route('houses.index');
        } catch (\Exception $e) {
            Log::error('Failed to update house: ' . $e->getMessage());
            session()->flash('error', 'Failed to update house. Please try again.');
            return null;
        }
    }

    public function render()
    {
        return view('livewire.houses.edit-house');
    }
}
