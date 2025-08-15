<div>
    <div class="space-y-6">
        <!-- Header with Profile Actions -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Security Dashboard</h1>
                <p class="text-gray-600 dark:text-gray-400">Welcome back, {{ auth()->user()->name }}</p>
            </div>
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.away="open = false" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-full shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <div class="flex items-center">
                        <div class="h-9 w-9 rounded-full overflow-hidden bg-gray-300 dark:bg-gray-600 flex items-center justify-center mr-2">
                            @if(auth()->user()->getProfilePictureUrl())
                                <img src="{{ auth()->user()->getProfilePictureUrl() }}" alt="Profile Picture" class="h-full w-full object-cover">
                            @else
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ auth()->user()->getInitials() }}</span>
                            @endif
                        </div>
                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                    </div>
                    <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5" style="display: none;">
                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg class="mr-3 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            Edit Profile
                        </a>
                        <hr class="border-gray-200 dark:border-gray-700">
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 text-left">
                                <svg class="mr-3 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Active Exeats -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Active Exeats</h3>
                    <div class="mt-6">
                        <div class="flow-root">
                            <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($activeExeats as $exeat)
                                    <li class="py-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex flex-col">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $exeat->student->name ?? 'Unknown Student' }}</p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $exeat->house->name ?? 'Unknown House' }}</p>
                                            </div>
                                            <div class="flex flex-col items-end">
                                                <div class="flex items-center space-x-2">
                                                    <x-status-badge :status="$exeat->status" />
                                                    <x-security-status-badge :status="$exeat->security_status" />
                                                </div>
                                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                    @if($exeat->status === 'approved')
                                                        Departs: {{ $exeat->departure_date ? $exeat->departure_date->format('H:i') : 'Not set' }}
                                                    @else
                                                        Returns: {{ $exeat->return_date ? $exeat->return_date->format('H:i') : 'Not set' }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <a href="{{ route('exeat-requests.show', $exeat) }}" class="text-sm text-primary-600 hover:text-primary-900">View Details</a>
                                        </div>
                                    </li>
                                @empty
                                    <li class="py-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400 text-center">No active exeats at the moment.</p>
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overdue Exeats -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Overdue Exeats</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Students who have not returned by their scheduled time</p>
                    <div class="mt-6">
                        <div class="flow-root">
                            <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($overdueExeats as $exeat)
                                    <li class="py-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex flex-col">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $exeat->student->name ?? 'Unknown Student' }}</p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $exeat->house->name ?? 'Unknown House' }}</p>
                                            </div>
                                            <div class="flex flex-col items-end">
                                                <p class="text-sm text-red-600 dark:text-red-400">
                                                    {{ $exeat->return_date ? $exeat->return_date->diffForHumans() : 'No return date' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <a href="{{ route('exeat-requests.show', $exeat) }}" class="text-sm text-primary-600 hover:text-primary-900">View Details</a>
                                        </div>
                                    </li>
                                @empty
                                    <li class="py-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400 text-center">No overdue exeats.</p>
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                <div class="mt-6 flow-root">
                    <ul role="list" class="-mb-8">
                        @foreach($recentLogs as $log)
                            <li>
                                <div class="relative pb-8">
                                    @unless($loop->last)
                                        <span class="absolute left-5 top-5 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
                                    @endunless
                                    <div class="relative flex items-start space-x-3">
                                        <div class="relative px-1">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 ring-8 ring-white dark:ring-gray-800">
                                                @if($log->action === 'departed')
                                                    <svg class="h-5 w-5 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                                    </svg>
                                                @else
                                                    <svg class="h-5 w-5 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                                                    </svg>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div>
                                                <div class="text-sm">
                                                    <a href="#" class="font-medium text-gray-900 dark:text-white">{{ $log->exeatRequest->student->name ?? 'Unknown Student' }}</a>
                                                </div>
                                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                                                    {{ ucfirst($log->action) }} by {{ $log->user->name ?? 'Unknown User' }}
                                                    @if($log->notes)
                                                        - {{ $log->notes }}
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                                <a href="{{ route('exeat-requests.show', $log->exeatRequest) }}" class="text-primary-600 hover:text-primary-900">View Details</a>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $log->created_at ? $log->created_at->diffForHumans() : 'Unknown time' }}
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
