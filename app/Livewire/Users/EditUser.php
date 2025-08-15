<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Models\House;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EditUser extends Component
{
    public $layout = 'layouts.app';

    public User $user;
    public $name;
    public $email;
    public $role;
    public $house_id;
    public $password;
    public $password_confirmation;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->house_id = $user->house_id;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'role' => ['required', 'string', 'in:administrator,head,assistant_head,senior_housemaster,housemaster,security,student'],
            'house_id' => ['required_if:role,student,housemaster,senior_housemaster', 'nullable', 'exists:houses,id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function save()
    {
        $this->validate();

        // If the role changed from housemaster/senior_housemaster, remove them as housemaster from their old house
        if (in_array($this->user->role, ['housemaster', 'senior_housemaster']) && !in_array($this->role, ['housemaster', 'senior_housemaster'])) {
            House::where('housemaster_id', $this->user->id)->update(['housemaster_id' => null]);
        }

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'house_id' => $this->house_id,
        ]);

        // If the user is now a housemaster or senior housemaster and assigned to a house, make them the housemaster of that house
        if (in_array($this->role, ['housemaster', 'senior_housemaster']) && $this->house_id) {
            $house = House::find($this->house_id);
            $house->housemaster_id = $this->user->id;
            $house->save();
        }

        if ($this->password) {
            $this->user->update([
                'password' => Hash::make($this->password),
            ]);
        }

        session()->flash('flash.banner', 'User updated successfully.');
        session()->flash('flash.bannerStyle', 'success');

        return redirect()->route('users.index');
    }

    public function render()
    {
        return view('livewire.users.edit-user', [
            'houses' => House::with('housemaster')->get()
        ]);
    }
}
