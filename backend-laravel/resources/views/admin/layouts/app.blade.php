<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin Dashboard')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-gray-50 text-gray-900">

    <div class="min-h-screen">

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-blue-100 bg-white lg:block"
        >
            <div class="flex h-full flex-col">

                {{-- Logo --}}
                <div class="flex h-20 items-center border-b border-gray-100 px-6">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3"
                    >
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="22"
                                height="22"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="text-white"
                            >
                                <circle cx="5.5" cy="17.5" r="3.5"/>
                                <circle cx="18.5" cy="17.5" r="3.5"/>
                                <path d="M15 6h-3l-4 7h7l-2-4h3"/>
                                <path d="M5.5 17.5 9 10"/>
                                <path d="M18.5 17.5 15 13"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-base font-bold text-blue-700">
                                Rental Motor
                            </h1>
                            <p class="text-xs text-gray-500">
                                Admin Panel
                            </p>
                        </div>
                    </a>
                </div>

                {{-- Navigation --}}
                <nav class="flex-1 space-y-2 px-4 py-6">

                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Menu Utama
                    </p>

                    {{-- Dashboard --}}
<a
    href="{{ route('admin.dashboard') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-lg transition
    {{ request()->routeIs('admin.dashboard')
        ? 'bg-blue-600 text-white'
        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}"
>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        width="19"
        height="19"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
    >
        <rect width="7" height="9" x="3" y="3" rx="1"/>
        <rect width="7" height="5" x="14" y="3" rx="1"/>
        <rect width="7" height="9" x="14" y="12" rx="1"/>
        <rect width="7" height="5" x="3" y="16" rx="1"/>
    </svg>

    Dashboard
</a>


{{-- Bookings --}}
<a
    href="{{ route('admin.bookings.index') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-lg transition
    {{ request()->routeIs('admin.bookings.*')
        ? 'bg-blue-600 text-white'
        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}"
>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        width="19"
        height="19"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
    >
        <rect width="18" height="18" x="3" y="4" rx="2"/>
        <line x1="16" x2="16" y1="2" y2="6"/>
        <line x1="8" x2="8" y1="2" y2="6"/>
        <line x1="3" x2="21" y1="10" y2="10"/>
    </svg>

    Booking
</a>


{{-- Motors --}}
<a
    href="{{ route('admin.motors.index') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-lg transition
    {{ request()->routeIs('admin.motors.*')
        ? 'bg-blue-600 text-white'
        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}"
>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        width="19"
        height="19"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
    >
        <circle cx="5.5" cy="17.5" r="3.5"/>
        <circle cx="18.5" cy="17.5" r="3.5"/>
        <path d="M15 6h-3l-4 7h7l-2-4h3"/>
        <path d="M5.5 17.5 9 10"/>
        <path d="M18.5 17.5 15 13"/>
    </svg>

    Data Motor
</a>

                </nav>

                {{-- Bottom sidebar --}}
                <div class="border-t border-gray-100 p-4">

                    <div class="rounded-xl bg-blue-50 p-4">
                        <p class="text-xs font-semibold text-blue-700">
                            Rental Motor Denpasar
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Admin Management System
                        </p>
                    </div>

                </div>

            </div>
        </aside>


        {{-- Main Content --}}
        <div class="lg:pl-64">

            {{-- Topbar --}}
            <header class="sticky top-0 z-30 border-b border-gray-100 bg-white/95 backdrop-blur">
                <div class="flex h-20 items-center justify-between px-5 sm:px-8">

                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            @yield('page-title', 'Dashboard')
                        </h2>

                        <p class="text-sm text-gray-500">
                            Kelola rental motor dengan mudah.
                        </p>
                    </div>

                    {{-- Admin --}}
                    <div class="flex items-center gap-3">

                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold text-gray-800">
                                Administrator
                            </p>

                            <p class="text-xs text-gray-500">
                                Admin
                            </p>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100">
                            <span class="text-sm font-bold text-blue-700">
                                A
                            </span>
                        </div>

                    </div>

                </div>
            </header>


            {{-- Page Content --}}
            <main class="p-5 sm:p-8">

                @yield('content')

            </main>

        </div>

    </div>

    @stack('scripts')

</body>
</html>