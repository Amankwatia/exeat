<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class EditProfile extends Component
{
    use WithFileUploads;

    public $name;
    public $email;
    public $current_password;
    public $password;
    public $password_confirmation;
    public $profile_picture;
    public $existing_profile_picture;

    public function mount()
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
        $this->existing_profile_picture = auth()->user()->profile_picture;
    }

    public function updateProfile()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
            'profile_picture' => ['nullable', 'image', 'max:2048'], // 2MB max
        ]);

        $user = auth()->user();

        // Handle profile picture upload
        if ($this->profile_picture) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Store new profile picture
            $path = $this->profile_picture->store('profile-pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $user->update($validated);

        // Refresh the user data and component state
        $user->fresh();
        $this->existing_profile_picture = $user->profile_picture;
        $this->profile_picture = null; // Clear the uploaded file

        $this->dispatch('profile-updated');
        session()->flash('message', 'Profile updated successfully!');
    }

    public function removeProfilePicture()
    {
        $user = auth()->user();

        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->update(['profile_picture' => null]);
        $this->existing_profile_picture = null;
        $this->profile_picture = null;

        $this->dispatch('profile-updated');
    }

    public function updatePassword()
    {
        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);

        $this->dispatch('password-updated');
    }

    public function render()
    {
        return view('livewire.edit-profile');
    }
}
