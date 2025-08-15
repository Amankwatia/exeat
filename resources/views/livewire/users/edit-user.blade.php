<div>
    <div class="sm:flex sm:items-center mb-8">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900 dark:text-gray-100">Edit User</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Update user information.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
        <form wire:submit="save" class="space-y-6">
            <div class="px-4 py-6 sm:p-8">
                <div class="space-y-6 sm:space-y-5">
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">Name</label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <input wire:model="name" type="text" id="name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6" />
                    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="email" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">Email address</label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <input wire:model="email" type="email" id="email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6" />
                    @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="role" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">Role</label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <select wire:model.live="role" id="role" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6">
                        <option value="student">Student</option>
                        <option value="housemaster">House Master</option>
                        <option value="senior_housemaster">Senior House Master</option>
                        <option value="assistant_head">Assistant Head</option>
                        <option value="head">Head</option>
                        <option value="security">Security</option>
                        <option value="administrator">Administrator</option>
                    </select>
                    @error('role') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            @if(in_array($role, ['student', 'housemaster', 'senior_housemaster']))
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="house" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">
                    House
                    @if(in_array($role, ['housemaster', 'senior_housemaster']))
                        <span class="text-xs text-gray-500">(will become the housemaster of this house)</span>
                    @endif
                </label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <select wire:model="house_id" id="house" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6">
                        <option value="">Select a house</option>
                        @foreach($houses as $house)
                            <option value="{{ $house->id }}">
                                {{ $house->name }}
                                @if(in_array($role, ['housemaster', 'senior_housemaster']) && $house->housemaster && $house->housemaster->id !== $user->id)
                                    (Current: {{ $house->housemaster->name }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('house_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    @if(in_array($role, ['housemaster', 'senior_housemaster']))
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Note: Assigning a housemaster to a house will replace any existing housemaster.
                        </p>
                    @endif
                </div>
            </div>
            @endif

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="password" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">New Password</label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <input wire:model="password" type="password" id="password" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6" />
                    <p class="mt-1 text-sm text-gray-500">Leave blank to keep current password</p>
                    @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="password_confirmation" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">Confirm New Password</label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <input wire:model="password_confirmation" type="password" id="password_confirmation" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6" />
                </div>
            </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-x-6 border-t border-gray-900/10 dark:border-gray-700 px-4 py-4 sm:px-8">
                <a href="{{ route('users.index') }}" class="text-sm font-semibold leading-6 text-gray-900 dark:text-gray-100">Cancel</a>
                <button type="submit" class="inline-flex justify-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">Update User</button>
            </div>
        </form>
    </div>
</div>
