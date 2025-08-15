<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <div class="grid grid-cols-5 gap-4">
            <!-- Search -->
            <div>
                <label for="search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input wire:model.debounce.300ms="search" type="search" id="search" class="block w-full rounded-md border-0 py-1.5 pl-10 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6" placeholder="Search students or reasons">
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status" class="sr-only">Status</label>
                <select wire:model.live="status" id="status" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="departed">Departed</option>
                    <option value="returned">Returned</option>
                </select>
            </div>

            <!-- Security Assessment Filter -->
            <div>
                <label for="security_status" class="sr-only">Security Assessment</label>
                <select wire:model.live="securityStatus" id="security_status" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    <option value="">All Assessments</option>
                    <option value="ontime">On Time</option>
                    <option value="overstay">Overstay</option>
                    <option value="pending_assessment">Pending Assessment</option>
                    <option value="assessed">Any Assessment</option>
                    <option value="not_applicable">N/A</option>
                </select>
            </div>

            <!-- House Filter -->
            @unless(auth()->user()->hasRole('housemaster'))
            <div>
                <label for="house_id" class="sr-only">House</label>
                <select wire:model.live="houseId" id="house_id" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    <option value="">All Houses</option>
                    @foreach($houses as $house)
                        <option value="{{ $house->id }}">{{ $house->name }}</option>
                    @endforeach
                </select>
            </div>
            @else
            <!-- Empty column for housemasters to maintain grid balance -->
            <div></div>
            @endunless

            <!-- Date Range -->
            <div>
                <label class="sr-only">Date Range</label>
                <div class="flex space-x-1">
                    <input wire:model.live="fromDate" type="date" placeholder="From" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                    <input wire:model.live="toDate" type="date" placeholder="To" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-700 sm:text-sm sm:leading-6">
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900 dark:text-gray-100">Exeat Requests</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">A list of all exeat requests in the system.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <div class="flex gap-3">
                @if(auth()->user()->role === 'housemaster' || auth()->user()->role === 'senior_housemaster')
                    <a href="{{ route('housemaster.dashboard') }}" class="block rounded-md bg-gray-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-gray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-600">
                        <svg class="inline-block w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v3H8V5z"></path>
                        </svg>
                        Housemaster Dashboard
                    </a>
                @endif
                <a href="{{ route('exeat-requests.create') }}" class="block rounded-md bg-primary-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">Create Request</a>
            </div>
        </div>
    </div>

    <!-- Exeat Requests List -->
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <div class="flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 dark:text-white sm:pl-0">Student</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">House</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Reason</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Departure</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Return</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Security Assessment</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($exeatRequests as $exeat)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 dark:text-white sm:pl-0">
                                        {{ $exeat->student->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $exeat->house->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ Str::limit($exeat->reason, 30) }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $exeat->departure_date ? $exeat->departure_date->format('M d, Y H:i') : 'Not set' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $exeat->return_date ? $exeat->return_date->format('M d, Y H:i') : 'Not set' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <x-status-badge :status="$exeat->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        @if($exeat->security_status)
                                            <div class="flex items-center">
                                                <x-security-status-badge :status="$exeat->security_status" />
                                                @if($exeat->securityOfficer)
                                                    <span class="ml-2 text-xs text-gray-500 dark:text-gray-400" title="Assessed by {{ $exeat->securityOfficer->name }}">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    </span>
                                                @endif
                                            </div>
                                        @elseif(in_array($exeat->status, ['departed', 'returned']))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                Pending
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400 dark:text-gray-500">
                                                N/A
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <a href="{{ route('exeat-requests.show', $exeat) }}" class="text-primary-600 hover:text-primary-900 dark:hover:text-primary-400">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No exeat requests found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-3 sm:px-6">
            {{ $exeatRequests->links() }}
        </div>
    </div>
</div>
