<div>
    <form wire:submit.prevent="save" class="space-y-6">
        <div class="space-y-6 sm:space-y-5">
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">Name</label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <input wire:model.live="name" type="text" id="name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6" />
                    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6">
                <label for="capacity" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-100 sm:pt-1.5">Capacity</label>
                <div class="mt-2 sm:col-span-2 sm:mt-0">
                    <input wire:model.live="capacity" type="number" min="1" id="capacity" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/10 sm:max-w-md sm:text-sm sm:leading-6" />
                    @error('capacity') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('houses.index') }}" class="text-sm font-semibold leading-6 text-gray-900 dark:text-gray-100">Cancel</a>
            <button type="submit" wire:loading.attr="disabled" class="inline-flex justify-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                <span wire:loading.remove>Create House</span>
                <span wire:loading>Creating...</span>
            </button>
        </div>

        @if (session()->has('error'))
            <div class="mt-4 p-4 text-sm text-red-600 bg-red-100 rounded-md">
                {{ session('error') }}
            </div>
        @endif
    </form>
</div>
