<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Models\House;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Component
{
    public $layout = 'layouts.app';

    public $name;
    public $email;
    public $role = 'student';
    public $house_id;
    public $password;
    public $password_confirmation;

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'string', 'in:administrator,head,assistant_head,senior_housemaster,housemaster,security,student'],
            'house_id' => ['required_if:role,student,housemaster,senior_housemaster', 'nullable', 'exists:houses,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function save()
    {
        try {
            $this->validate();

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'house_id' => $this->house_id,
                'password' => Hash::make($this->password),
            ]);

            // If the user is a housemaster or senior housemaster and assigned to a house, make them the housemaster of that house
            if (in_array($this->role, ['housemaster', 'senior_housemaster']) && $this->house_id) {
                $house = House::find($this->house_id);
                $house->housemaster_id = $user->id;
                $house->save();
            }

            session()->flash('flash.banner', 'User created successfully.');
            session()->flash('flash.bannerStyle', 'success');

            return redirect()->route('users.index');

        } catch (\Exception $e) {
            session()->flash('flash.banner', 'Error creating user: ' . $e->getMessage());
            session()->flash('flash.bannerStyle', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.users.create-user', [
            'houses' => House::with('housemaster')->get()
        ]);
    }
}
