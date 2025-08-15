<div>
    @if (session()->has('message'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- Current Security Status Display -->
    @if($exeatRequest->security_status)
        <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
            <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">Security Assessment</h4>
            <div class="flex items-center justify-between">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $exeatRequest->security_status === 'ontime' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $statusOptions[$exeatRequest->security_status] ?? 'Unknown' }}
                    </span>
                    @if($exeatRequest->security_remarks)
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $exeatRequest->security_remarks }}</p>
                    @endif
                    @if($exeatRequest->securityOfficer)
                        <p class="mt-1 text-xs text-gray-500">
                            Assessed by {{ $exeatRequest->securityOfficer->name }}
                            @if($exeatRequest->security_updated_at)
                                on {{ $exeatRequest->security_updated_at->format('M d, Y H:i') }}
                            @endif
                        </p>
                    @endif
                </div>
                @if(auth()->user()->role === 'security' || auth()->user()->role === 'administrator')
                    <div>
                        <button wire:click="toggleForm"
                                style="background-color: #6b7280; color: white; padding: 6px 12px; border-radius: 4px; border: 1px solid #d1d5db; cursor: pointer;"
                                class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ $showForm ? 'Cancel' : 'Update' }}
                        </button>
                        <p class="text-xs text-blue-600 mt-1">^ This should be a clickable Update button</p>
                    </div>
                @endif
            </div>
        </div>
    @else
        <!-- No Security Assessment Yet -->
        @if(auth()->user()->role === 'security' || auth()->user()->role === 'administrator')
            <div class="mb-4 p-4 bg-yellow-50 dark:bg-yellow-900 rounded-lg border-2 border-yellow-400">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Security Assessment Needed</h4>
                        <p class="text-sm text-yellow-700 dark:text-yellow-300">No security remarks have been added for this exeat request.</p>
                        <p class="text-xs text-red-600 mt-2">DEBUG: User role: {{ auth()->user()->role }} | ShowForm: {{ $showForm ? 'true' : 'false' }}</p>
                    </div>
                    <div>
                        <button wire:click="toggleForm"
                                style="background-color: #d97706; color: white; padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer;"
                                class="inline-flex items-center px-3 py-1.5 border border-transparent shadow-sm text-xs font-medium rounded text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                            Add Assessment
                        </button>
                        <p class="text-xs text-blue-600 mt-1">^ This should be a clickable button</p>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-4 p-4 bg-red-50 border-2 border-red-400 rounded-lg">
                <p class="text-red-600">DEBUG: User role '{{ auth()->user()->role }}' cannot access security assessment</p>
            </div>
        @endif
    @endif

    <!-- Security Remarks Form -->
    @if($showForm && (auth()->user()->role === 'security' || auth()->user()->role === 'administrator'))
        <div class="mb-4 p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
            <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-4">Security Assessment</h4>

            <form wire:submit.prevent="saveRemarks">
                <div class="space-y-4">
                    <!-- Security Status Dropdown -->
                    <div>
                        <label for="security_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Return Status
                        </label>
                        <select wire:model="security_status" id="security_status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Select status...</option>
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('security_status')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Security Remarks Textarea -->
                    <div>
                        <label for="security_remarks" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Additional Remarks (Optional)
                        </label>
                        <textarea wire:model="security_remarks" id="security_remarks" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                  placeholder="Add any additional notes about the student's return..."></textarea>
                        @error('security_remarks')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center space-x-3">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Save Assessment
                        </button>
                        <button type="button" wire:click="toggleForm"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif
</div>
