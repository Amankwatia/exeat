<div>
    <div class="max-w-2xl mx-auto">
        <form wire:submit.prevent="submit" class="space-y-6 bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
            <!-- Student Selection (only for non-students) -->
            @if(auth()->user()->role !== 'student')
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                        Student <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <select wire:model="student_id" id="student_id" name="student_id" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                            <option value="">Select a student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">
                                    {{ $student->name }}
                                    @if(in_array(auth()->user()->role, ['administrator', 'head', 'assistant_head']) && $student->house)
                                        ({{ $student->house->name }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('student_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @if(empty($students) || $students->count() === 0)
                        <p class="mt-2 text-sm text-yellow-600">
                            @if(in_array(auth()->user()->role, ['housemaster', 'senior_housemaster']))
                                No students found in your house. Please contact the administrator.
                            @else
                                No students found in the system.
                            @endif
                        </p>
                    @endif
                </div>
            @else
                <!-- Show student name for student users -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Student</label>
                    <div class="mt-1">
                        <p class="block w-full rounded-md border-0 py-1.5 px-3 text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 sm:text-sm sm:leading-6">
                            {{ auth()->user()->name }}
                            @if(auth()->user()->house)
                                ({{ auth()->user()->house->name }})
                            @endif
                        </p>
                    </div>
                </div>
            @endif

            <!-- Reason -->
            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Reason</label>
                <div class="mt-1">
                    <input type="text" wire:model="reason" id="reason" name="reason" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6" placeholder="Brief reason for exeat">
                </div>
                @error('reason')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Details -->
            <div>
                <label for="details" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Details</label>
                <div class="mt-1">
                    <textarea wire:model="details" id="details" name="details" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6" placeholder="Additional details (optional)"></textarea>
                </div>
                @error('details')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Dates -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="departure_date" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Departure Date</label>
                    <div class="mt-1">
                        <input type="datetime-local" wire:model="departure_date" id="departure_date" name="departure_date" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    </div>
                    @error('departure_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="return_date" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Return Date</label>
                    <div class="mt-1">
                        <input type="datetime-local" wire:model="return_date" id="return_date" name="return_date" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    </div>
                    @error('return_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Destination -->
            <div>
                <label for="destination" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Destination</label>
                <div class="mt-1">
                    <input type="text" wire:model="destination" id="destination" name="destination" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6" placeholder="Where are you going?">
                </div>
                @error('destination')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Guardian Information -->
            <div class="space-y-6">
                <div>
                    <label for="guardian_name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Guardian Name</label>
                    <div class="mt-1">
                        <input type="text" wire:model="guardian_name" id="guardian_name" name="guardian_name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    </div>
                    @error('guardian_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="guardian_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Guardian Phone</label>
                    <div class="mt-1">
                        <input type="tel" wire:model="guardian_phone" id="guardian_phone" name="guardian_phone" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    </div>
                    @error('guardian_phone')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="guardian_email" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Guardian Email</label>
                    <div class="mt-1">
                        <input type="email" wire:model="guardian_email" id="guardian_email" name="guardian_email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    </div>
                    @error('guardian_email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    Submit Request
                </button>
            </div>
        </form>
    </div>
</div>
