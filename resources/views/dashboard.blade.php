<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight inline-flex items-center gap-2">
            <i class="fa-solid fa-hand-wave text-indigo-500"></i>
            <span>Welcome back, {{ auth()->user()->name }}</span>
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Stats --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 {{ auth()->user()->isTechnician() ? 'lg:grid-cols-5' : '' }} gap-4">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                    <p class="text-3xl font-bold text-yellow-500">{{ $stats['pending'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Pending</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                    <p class="text-3xl font-bold text-green-500">{{ $stats['accepted'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Accepted</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                    <p class="text-3xl font-bold text-blue-500">{{ $stats['completed'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Completed</p>
                </div>

                @if (auth()->user()->isTechnician())
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                        <p class="text-3xl font-bold text-purple-500">{{ $stats['reviews'] }}</p>
                        <p class="text-sm text-gray-500 mt-1">Reviews</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                        <p class="text-3xl font-bold text-yellow-400">{{ $stats['rating'] ?: '—' }}</p>
                        <p class="text-sm text-gray-500 mt-1">Avg Rating <i class="fa-solid fa-star text-yellow-400"></i></p>
                    </div>
                @endif
            </div>

            {{-- Quick actions --}}
            <div class="flex flex-wrap gap-3">
                @if (!auth()->user()->isTechnician())
                    <a href="{{ route('technicians.index') }}"
                       class="bg-gray-800 text-white px-5 py-2 rounded-md text-sm hover:bg-gray-700 inline-flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Find a Technician</span>
                    </a>
                @endif
                <a href="{{ route('bookings.index') }}"
                   class="border border-gray-300 text-gray-700 px-5 py-2 rounded-md text-sm hover:bg-gray-50 inline-flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>View All Bookings</span>
                </a>
            </div>

            {{-- Recent Bookings --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Recent Bookings</h3>
                </div>

                @if ($recentBookings->isEmpty())
                    <p class="text-gray-500 text-sm text-center py-10">No bookings yet.</p>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach ($recentBookings as $booking)
                            <li class="px-5 py-4 flex justify-between items-center">
                                <div>
                                    <p class="font-medium text-sm text-gray-800">
                                        @if (auth()->user()->isTechnician())
                                            {{ $booking->client->name }}
                                        @else
                                            {{ $booking->technician->name }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5 line-clamp-1">{{ $booking->description }}</p>
                                    @if ($booking->scheduled_at)
                                        <p class="text-xs text-gray-400 mt-0.5 inline-flex items-center gap-2"><i class="fa-solid fa-calendar-days text-xs"></i>{{ $booking->scheduled_at->format('d M Y, H:i') }}</p>
                                    @endif
                                </div>
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                    {{ $booking->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $booking->status === 'accepted'  ? 'bg-green-100 text-green-700'  : '' }}
                                    {{ $booking->status === 'declined'  ? 'bg-red-100 text-red-700'      : '' }}
                                    {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700'    : '' }}
                                ">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="px-5 py-3 border-t border-gray-100">
                        <a href="{{ route('bookings.index') }}" class="text-sm text-indigo-600 hover:underline">View all →</a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
