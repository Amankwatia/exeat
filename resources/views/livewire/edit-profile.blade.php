<div class="space-y-6">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Profile Information</h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update your account's profile information.</p>

        <form wire:submit="updateProfile" class="mt-6 space-y-6" enctype="multipart/form-data">
            <!-- Profile Picture Section -->
            <div>
                <x-input-label value="Profile Picture" />
                <div class="mt-2 flex items-center space-x-4">
                    <div class="h-20 w-20 rounded-full overflow-hidden bg-gray-300 dark:bg-gray-600 flex items-center justify-center">
                        @if($existing_profile_picture)
                            <img src="{{ asset('storage/' . $existing_profile_picture) }}" alt="Profile Picture" class="h-full w-full object-cover">
                        @elseif($profile_picture)
                            <img src="{{ $profile_picture->temporaryUrl() }}" alt="Preview" class="h-full w-full object-cover">
                        @else
                            <span class="text-lg font-medium text-gray-700 dark:text-gray-300">{{ auth()->user()->getInitials() }}</span>
                        @endif
                    </div>
                    <div class="flex flex-col space-y-2">
                        <input type="file" wire:model="profile_picture" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @if($existing_profile_picture)
                            <button type="button" wire:click="removeProfilePicture" class="text-sm text-red-600 hover:text-red-800">Remove Picture</button>
                        @endif
                    </div>
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('profile_picture')" />
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">JPG, PNG or GIF. Max size 2MB.</p>
            </div>

            <div>
                <x-input-label for="name" value="Name" />
                <x-text-input wire:model="name" id="name" type="text" class="mt-1 block w-full" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input wire:model="email" id="email" type="email" class="mt-1 block w-full" required />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Save</x-primary-button>
            </div>
        </form>
    </div>

    <div>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Update Password</h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Ensure your account is using a long, random password to stay secure.</p>

        <form wire:submit="updatePassword" class="mt-6 space-y-6">
            <div>
                <x-input-label for="current_password" value="Current Password" />
                <x-text-input wire:model="current_password" id="current_password" type="password" class="mt-1 block w-full" />
                <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="New Password" />
                <x-text-input wire:model="password" id="password" type="password" class="mt-1 block w-full" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Confirm Password" />
                <x-text-input wire:model="password_confirmation" id="password_confirmation" type="password" class="mt-1 block w-full" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Save</x-primary-button>
            </div>
        </form>
    </div>
</div>
