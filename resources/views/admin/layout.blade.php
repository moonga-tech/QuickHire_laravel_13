<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — KitweFixFinder</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="px-6 py-5 border-b border-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold inline-flex items-center gap-2"><i class="fa-solid fa-wrench"></i> Admin Panel</a>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.users.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                    <i class="fa-solid fa-users"></i>
                    Users
                </a>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                    <i class="fa-solid fa-layer-group"></i>
                    Categories
                </a>
                <a href="{{ route('admin.bookings.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm {{ request()->routeIs('admin.bookings.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    Bookings
                </a>
            </nav>
            <div class="px-4 py-4 border-t border-gray-700">
                <a href="{{ route('dashboard') }}" class="text-xs text-gray-400 hover:text-white inline-flex items-center gap-1"><i class="fa-solid fa-arrow-left"></i> Back to App</a>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">
                <h1 class="text-lg font-semibold text-gray-800">{{ $title ?? 'Admin' }}</h1>
                <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
            </header>

            <main class="flex-1 p-8">
                @if (session('success'))
                    <p class="mb-6 text-sm text-green-600 bg-green-50 border border-green-200 rounded-md px-4 py-3">
                        {{ session('success') }}
                    </p>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
