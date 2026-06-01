<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Technician Profile
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Profile Card --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-5 mb-4">
                    <x-avatar :user="$technicianProfile->user" size="lg" />
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">{{ $technicianProfile->user->name }}</h3>
                        <p class="text-gray-500 inline-flex items-center gap-2">
                            @if (str_starts_with($technicianProfile->category->icon, 'fa-'))
                                <i class="{{ $technicianProfile->category->icon }} text-base"></i>
                            @else
                                {{ $technicianProfile->category->icon }}
                            @endif
                            <span>{{ $technicianProfile->category->name }}</span>
                        </p>
                        <p class="text-sm text-gray-500 mt-1 inline-flex items-center gap-2"><i class="fa-solid fa-location-dot text-sm"></i>{{ $technicianProfile->location }}</p>
                    </div>
                    <div class="ml-auto text-right">
                        @if ($technicianProfile->hourly_rate)
                            <p class="text-lg font-bold text-gray-800">K{{ number_format($technicianProfile->hourly_rate) }}/hr</p>
                        @endif
                        @php $avg = $technicianProfile->averageRating(); @endphp
                        @if ($avg)
                            <p class="text-yellow-500">
                                @for ($i = 0; $i < floor($avg); $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                                <span class="text-gray-500 ml-1">{{ number_format($avg, 1) }}</span>
                            </p>
                        @endif
                        <span class="{{ $technicianProfile->is_available ? 'text-green-600' : 'text-red-500' }} text-sm font-medium inline-flex items-center gap-2">
                            <i class="fa-solid {{ $technicianProfile->is_available ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                            <span>{{ $technicianProfile->is_available ? 'Available' : 'Unavailable' }}</span>
                        </span>
                    </div>
                </div>

                @if ($technicianProfile->bio)
                    <p class="text-gray-600 text-sm">{{ $technicianProfile->bio }}</p>
                @endif
            </div>

            {{-- Booking Form --}}
            @auth
                @if (!auth()->user()->isTechnician())
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h4 class="font-semibold text-gray-800 mb-4">Book this Technician</h4>

                        @if (session('success'))
                            <p class="mb-4 text-sm text-green-600">{{ session('success') }}</p>
                        @endif

                        <form method="POST" action="{{ route('bookings.store', $technicianProfile) }}" class="space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="description" value="Describe the job" />
                                <textarea id="description" name="description" rows="3"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label for="scheduled_at" value="Preferred Date & Time" />
                                <x-text-input id="scheduled_at" name="scheduled_at" type="datetime-local"
                                    class="mt-1 block w-full" :value="old('scheduled_at')" />
                                <x-input-error :messages="$errors->get('scheduled_at')" class="mt-1" />
                            </div>
                            <x-primary-button>Send Booking Request</x-primary-button>
                        </form>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
                    <p class="text-gray-600 mb-3">Please log in to book this technician.</p>
                    <a href="{{ route('login') }}" class="inline-block bg-gray-800 text-white px-5 py-2 rounded-md text-sm hover:bg-gray-700">Log in</a>
                </div>
            @endauth

            {{-- Reviews --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="font-semibold text-gray-800 mb-4">
                    Reviews ({{ $technicianProfile->user->reviewsReceived->count() }})
                </h4>

                @forelse ($technicianProfile->user->reviewsReceived as $review)
                    <div class="border-b border-gray-100 pb-4 mb-4 last:border-0 last:mb-0 last:pb-0">
                        <div class="flex justify-between items-center mb-1">
                            <p class="font-medium text-sm text-gray-800">{{ $review->client->name }}</p>
                        <p class="text-yellow-500 text-sm">
                            @for ($i = 0; $i < $review->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </p>
                        </div>
                        @if ($review->comment)
                            <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-1">{{ $review->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No reviews yet.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
