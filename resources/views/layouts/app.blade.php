<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Exeat Management System') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>
<body class="h-full font-sans antialiased bg-gray-100 dark:bg-gray-900">
    <div class="min-h-full">
        <!-- Navigation -->
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <h1 class="text-xl font-bold text-gray-900 dark:text-white">EMS</h1>
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-500/10 hover:text-primary-600 dark:text-slate-300 dark:hover:bg-primary-400/10 dark:hover:text-primary-400' }}">Dashboard</a>

                                    @if(auth()->user()->canApproveExeats())
                                        <a href="{{ route('exeat-requests.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('exeat-requests.*') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-500/10 hover:text-primary-600 dark:text-slate-300 dark:hover:bg-primary-400/10 dark:hover:text-primary-400' }}">Exeat Requests</a>
                                    @endif

                                    @can('manage-users')
                                        <a href="{{ route('users.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('users.*') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-500/10 hover:text-primary-600 dark:text-slate-300 dark:hover:bg-primary-400/10 dark:hover:text-primary-400' }}">User Management</a>
                                    @endcan
                                    @if(auth()->user()->hasRole('administrator'))
                                        <a href="{{ route('houses.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('houses.*') ? 'bg-primary-600 text-white' : 'text-slate-600 hover:bg-primary-500/10 hover:text-primary-600 dark:text-slate-300 dark:hover:bg-primary-400/10 dark:hover:text-primary-400' }}">Houses</a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6">
                            @auth
                                <!-- Profile dropdown -->
                                <div x-data="{ open: false }" class="relative ml-3">
                                    <div>
                                        <button @click="open = !open" type="button" class="relative flex max-w-xs items-center rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                            <span class="sr-only">Open user menu</span>
                                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-primary-600">
                                                <span class="text-sm font-medium leading-none text-white">{{ substr(auth()->user()->name, 0, 2) }}</span>
                                            </span>
                                        </button>
                                    </div>
                                    <div x-show="open" @click.away="open = false" class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white dark:bg-gray-800 py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700" role="menuitem" tabindex="-1">Profile</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700" role="menuitem" tabindex="-1">Sign out</button>
                                        </form>
                                    </div>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
                @if (isset($header))
                    <header class="mb-6">
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $header }}</h1>
                    </header>
                @endif

                <!-- Flash Messages -->
                @if (session('flash.banner'))
                    @php
                        $bannerStyle = session('flash.bannerStyle', 'info');
                        $alertClasses = match($bannerStyle) {
                            'success' => 'bg-green-50 text-green-800 border-green-200',
                            'danger' => 'bg-red-50 text-red-800 border-red-200',
                            default => 'bg-blue-50 text-blue-800 border-blue-200'
                        };
                        $iconColor = match($bannerStyle) {
                            'success' => 'text-green-400',
                            'danger' => 'text-red-400',
                            default => 'text-blue-400'
                        };
                    @endphp
                    <div class="mb-6 rounded-md p-4 border {{ $alertClasses }}">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                @if($bannerStyle === 'success')
                                    <svg class="h-5 w-5 {{ $iconColor }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                @elseif($bannerStyle === 'danger')
                                    <svg class="h-5 w-5 {{ $iconColor }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 {{ $iconColor }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium">
                                    {{ session('flash.banner') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
