<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Find a Technician
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Filters --}}
            <form method="GET" action="{{ route('technicians.index') }}" class="bg-white border border-gray-200 rounded-lg p-5 mb-8 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Category --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Category</label>
                        <select name="category" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    @if (str_starts_with($category->icon, 'fa-'))
                                        {{ $category->name }}
                                    @else
                                        {{ $category->icon }} {{ $category->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Location --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Location</label>
                        <input type="text" name="location" value="{{ request('location') }}"
                            placeholder="e.g. Kitwe CBD"
                            class="w-full border-gray-300 rounded-md shadow-sm text-sm" />
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Hourly Rate (K)</label>
                        <div class="flex gap-2">
                            <input type="number" name="min_rate" value="{{ request('min_rate') }}"
                                placeholder="Min" min="0"
                                class="w-full border-gray-300 rounded-md shadow-sm text-sm" />
                            <input type="number" name="max_rate" value="{{ request('max_rate') }}"
                                placeholder="Max" min="0"
                                class="w-full border-gray-300 rounded-md shadow-sm text-sm" />
                        </div>
                    </div>

                    {{-- Min Rating --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Min Rating</label>
                        <select name="min_rating" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Any Rating</option>
                            @foreach ([1,2,3,4,5] as $r)
                                <option value="{{ $r }}" {{ request('min_rating') == $r ? 'selected' : '' }}>
                                    {{ $r }}+ stars
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    {{-- Sort --}}
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-medium text-gray-600">Sort by</label>
                        <select name="sort" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="rate_asc" {{ request('sort') === 'rate_asc' ? 'selected' : '' }}>Rate: Low to High</option>
                            <option value="rate_desc" {{ request('sort') === 'rate_desc' ? 'selected' : '' }}>Rate: High to Low</option>
                        </select>
                    </div>

                    {{-- Availability toggle --}}
                    <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="show_unavailable" value="1"
                            {{ request('show_unavailable') ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        Show unavailable technicians
                    </label>

                    <div class="flex gap-2 ml-auto">
                        <button type="submit" class="bg-gray-800 text-white px-5 py-2 rounded-md text-sm hover:bg-gray-700">
                            Search
                        </button>
                        @if(request()->hasAny(['category','location','min_rate','max_rate','min_rating','sort','show_unavailable']))
                            <a href="{{ route('technicians.index') }}" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-md text-sm hover:bg-gray-50">
                                Clear
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Category pills --}}
            <div class="flex flex-wrap gap-2 mb-8">
                @foreach ($categories as $category)
                    <a href="{{ route('technicians.index', ['category' => $category->id]) }}"
                       class="px-4 py-1.5 rounded-full text-sm border {{ request('category') == $category->id ? 'bg-gray-800 text-white border-gray-800' : 'border-gray-300 text-gray-600 hover:border-gray-500' }}">
                        @if (str_starts_with($category->icon, 'fa-'))
                            <i class="{{ $category->icon }}"></i>
                        @else
                            {{ $category->icon }}
                        @endif
                        <span class="ms-2">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>

            {{-- Results count --}}
            <p class="text-sm text-gray-500 mb-4">{{ $technicians->total() }} technician{{ $technicians->total() !== 1 ? 's' : '' }} found</p>

            {{-- Grid --}}
            @if ($technicians->isEmpty())
                <div class="text-center py-20">
                    <p class="text-gray-500">No technicians found matching your filters.</p>
                    <a href="{{ route('technicians.index') }}" class="text-indigo-600 text-sm mt-2 inline-block hover:underline">Clear filters</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($technicians as $technician)
                        <a href="{{ route('technicians.show', $technician) }}"
                           class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow {{ !$technician->is_available ? 'opacity-60' : '' }}">
                            <div class="flex items-center gap-4 mb-3">
                                <x-avatar :user="$technician->user" size="md" />
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $technician->user->name }}</p>
                                    <p class="text-sm text-gray-500 inline-flex items-center gap-2">
                                        @if (str_starts_with($technician->category->icon, 'fa-'))
                                            <i class="{{ $technician->category->icon }} text-sm"></i>
                                        @else
                                            {{ $technician->category->icon }}
                                        @endif
                                        <span>{{ $technician->category->name }}</span>
                                    </p>
                                </div>
                                @if (!$technician->is_available)
                                    <span class="ml-auto text-xs text-red-500 font-medium">Unavailable</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $technician->bio }}</p>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 inline-flex items-center gap-2"><i class="fa-solid fa-location-dot text-xs"></i>{{ $technician->location }}</span>
                                @if ($technician->hourly_rate)
                                    <span class="font-medium text-gray-800">K{{ number_format($technician->hourly_rate) }}/hr</span>
                                @endif
                            </div>
                            @php $avg = $technician->averageRating(); @endphp
                            @if ($avg)
                                <div class="mt-2 text-sm text-yellow-500 inline-flex items-center gap-1">
                                    @for ($i = 0; $i < floor($avg); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                    <span class="text-gray-500 ml-2">{{ number_format($avg, 1) }}</span>
                                </div>
                            @endif
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $technicians->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
