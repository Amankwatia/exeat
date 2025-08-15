<?php

namespace App\Livewire\Houses;

use App\Models\House;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class CreateHouse extends Component
{
    public $name = '';
    public $capacity = null;

    protected $rules = [
        'name' => 'required|string|max:255|unique:houses',
        'capacity' => 'required|integer|min:1',
    ];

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

            $house = House::create([
                'name' => $this->name,
                'capacity' => $this->capacity,
            ]);

            if (!$house) {
                throw new \Exception('Failed to create house');
            }

            session()->flash('flash.banner', 'House created successfully.');
            session()->flash('flash.bannerStyle', 'success');

            return redirect()->route('houses.index');
        } catch (\Exception $e) {
            Log::error('Failed to create house: ' . $e->getMessage());
            session()->flash('error', 'Failed to create house. Please try again.');
            return null;
        }
    }

    public function render()
    {
        return view('livewire.houses.create-house');
    }
}
