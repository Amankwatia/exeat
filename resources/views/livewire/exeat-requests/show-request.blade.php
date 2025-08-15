<div class="space-y-6">
    <!-- Navigation Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Exeat Request Details</h1>
        @if(auth()->user()->hasRole('housemaster') || auth()->user()->hasRole('senior_housemaster'))
            <a href="{{ route('housemaster.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                </svg>
                Housemaster Dashboard
            </a>
        @endif
    </div>

    <!-- Exeat Request Details -->
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white">Request Information</h3>
                <div class="flex items-center space-x-2">
                    <x-status-badge :status="$exeatRequest->status" />
                    <x-security-status-badge :status="$exeatRequest->security_status" />
                </div>
            </div>
        </div>
        <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-5 sm:px-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Student</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->student->name }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">House</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->house->name }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Departure Date</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->departure_date ? $exeatRequest->departure_date->format('M d, Y H:i') : 'Not set' }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Return Date</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->return_date ? $exeatRequest->return_date->format('M d, Y H:i') : 'Not set' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Reason</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->reason }}</dd>
                </div>
                @if($exeatRequest->details)
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Additional Details</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->details }}</dd>
                    </div>
                @endif
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Destination</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->destination }}</dd>
                </div>

                <!-- Guardian Information -->
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Guardian Name</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->guardian_name }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Guardian Phone</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->guardian_phone }}</dd>
                </div>
                @if($exeatRequest->guardian_email)
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Guardian Email</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->guardian_email }}</dd>
                    </div>
                @endif

                @if($exeatRequest->approved_by)
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Approved By</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->approver->name }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Approved At</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->approved_at ? $exeatRequest->approved_at->format('M d, Y H:i') : 'Not set' }}</dd>
                    </div>
                @endif

                @if($exeatRequest->rejection_reason)
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Rejection Reason</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exeatRequest->rejection_reason }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>

    <!-- Actions -->
    @if($exeatRequest->status === 'pending' && auth()->user()->canApproveExeats())
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 space-y-4">
            <h4 class="text-lg font-medium text-gray-900 dark:text-white">Actions</h4>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Notes (Optional)</label>
                <div class="mt-1">
                    <textarea wire:model="notes" id="notes" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6"></textarea>
                </div>
            </div>

            <div class="flex space-x-4">
                <button wire:click="approve" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Approve Request
                </button>
                <button x-data @click="$wire.reject()" x-on:click.prevent="
                    if (await confirm('Are you sure you want to reject this request?')) {
                        const reason = await prompt('Please provide a reason for rejection:');
                        if (reason) {
                            $wire.set('rejectionReason', reason);
                            $wire.reject();
                        }
                    }" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Reject Request
                </button>
            </div>
        </div>
    @endif

    <!-- Security Actions -->
    @if(auth()->user()->hasRole('security') && in_array($exeatRequest->status, ['approved', 'departed']))
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 space-y-4">
            <h4 class="text-lg font-medium text-gray-900 dark:text-white">Security Actions</h4>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Notes (Optional)</label>
                <div class="mt-1">
                    <textarea wire:model="notes" id="notes" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6"></textarea>
                </div>
            </div>

            <div>
                @if($exeatRequest->status === 'approved')
                    <button wire:click="logDeparture" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Log Departure
                    </button>
                @elseif($exeatRequest->status === 'departed')
                    <button wire:click="logReturn" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Log Return
                    </button>
                @endif
            </div>
        </div>
    @endif

    <!-- Security Remarks Section -->
    @if(in_array($exeatRequest->status, ['departed', 'returned']) && (auth()->user()->role === 'security' || auth()->user()->role === 'administrator' || $exeatRequest->security_status))
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white">Security Assessment</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                    Security officer assessment of student return status.
                </p>
            </div>
            <div class="px-4 py-5 sm:px-6">
                <livewire:security-remarks :exeat-request="$exeatRequest" />
            </div>
        </div>
    @endif

    <!-- Activity Log -->
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white">Activity Log</h3>
        </div>
        <div class="border-t border-gray-200 dark:border-gray-700">
            <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($exeatRequest->logs as $log)
                    <li class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $log->user->name }}
                                        <span class="text-gray-500 dark:text-gray-400">{{ ucfirst($log->action) }}</span>
                                    </p>
                                    @if($log->notes)
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $log->notes }}</p>
                                    @endif
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
