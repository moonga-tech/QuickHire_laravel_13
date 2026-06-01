<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Bookings
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <p class="mb-6 text-sm text-green-600 bg-green-50 border border-green-200 rounded-md px-4 py-3">
                    {{ session('success') }}
                </p>
            @endif

            @if ($bookings->isEmpty())
                <p class="text-gray-500 text-center py-20">No bookings yet.</p>
            @else
                <div class="space-y-4">
                    @foreach ($bookings as $booking)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    @if (auth()->user()->isTechnician())
                                        <p class="font-semibold text-gray-800">{{ $booking->client->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $booking->client->email }}</p>
                                    @else
                                        <p class="font-semibold text-gray-800">{{ $booking->technician->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $booking->technician->email }}</p>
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
                            </div>

                            <p class="text-sm text-gray-600 mb-2">{{ $booking->description }}</p>

                            @if ($booking->scheduled_at)
                                <p class="text-xs text-gray-400 mb-3 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-xs"></i>
                                    <span>{{ $booking->scheduled_at->format('D, d M Y \a\t H:i') }}</span>
                                </p>
                            @endif

                            {{-- Message button --}}
                            <div class="mb-3">
                                <a href="{{ route('messages.show', $booking) }}"
                                   class="text-sm text-indigo-600 hover:underline inline-flex items-center gap-2">
                                   <i class="fa-solid fa-message"></i>
                                   <span>View Messages</span>
                                </a>
                            </div>

                            {{-- Technician actions --}}
                            @if (auth()->user()->isTechnician() && $booking->status === 'pending')
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('bookings.update', $booking) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="accepted">
                                        <button class="text-sm bg-green-600 text-white px-4 py-1.5 rounded-md hover:bg-green-700">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('bookings.update', $booking) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="declined">
                                        <button class="text-sm bg-red-600 text-white px-4 py-1.5 rounded-md hover:bg-red-700">Decline</button>
                                    </form>
                                </div>
                            @endif

                            @if (auth()->user()->isTechnician() && $booking->status === 'accepted')
                                <form method="POST" action="{{ route('bookings.update', $booking) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button class="text-sm bg-blue-600 text-white px-4 py-1.5 rounded-md hover:bg-blue-700">Mark as Completed</button>
                                </form>
                            @endif

                            {{-- Client review form --}}
                            @if (!auth()->user()->isTechnician() && $booking->status === 'completed' && !$booking->review)
                                <form method="POST" action="{{ route('reviews.store', $booking) }}" class="mt-4 space-y-3 border-t border-gray-100 pt-4">
                                    @csrf
                                    <p class="text-sm font-medium text-gray-700">Leave a Review</p>
                                    <div class="flex gap-2 items-center">
                                        <x-input-label for="rating_{{ $booking->id }}" value="Rating (1-5)" />
                                        <select name="rating" id="rating_{{ $booking->id }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}">{{ $i }} star</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <textarea name="comment" rows="2" placeholder="Write a comment (optional)"
                                        class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                    <x-primary-button>Submit Review</x-primary-button>
                                </form>
                            @endif

                            @if (!auth()->user()->isTechnician() && $booking->review)
                                <p class="mt-3 text-xs text-gray-400 border-t border-gray-100 pt-3 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-green-500"></i>
                                    <span>You reviewed this booking —
                                        @for ($i = 0; $i < $booking->review->rating; $i++)
                                            <i class="fa-solid fa-star text-yellow-400"></i>
                                        @endfor
                                    </span>
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
