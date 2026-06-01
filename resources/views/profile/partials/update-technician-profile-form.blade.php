<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Technician Profile') }}</h2>
        <p class="mt-1 text-sm text-gray-600">{{ __('Update your service details, location and availability.') }}</p>
    </header>

    <form method="POST" action="{{ route('technician-profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PATCH')

        <div>
            <x-input-label for="category_id" :value="__('Category')" />
            <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ optional($technicianProfile)->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->icon }} {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="location" :value="__('Location / Area')" />
            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
                :value="old('location', optional($technicianProfile)->location)"
                placeholder="e.g. Kitwe CBD, Parklands" />
            <x-input-error :messages="$errors->get('location')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="hourly_rate" :value="__('Hourly Rate (K)')" />
            <x-text-input id="hourly_rate" name="hourly_rate" type="number" class="mt-1 block w-full"
                :value="old('hourly_rate', optional($technicianProfile)->hourly_rate)"
                placeholder="e.g. 100" min="0" />
            <x-input-error :messages="$errors->get('hourly_rate')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="bio" :value="__('Bio')" />
            <textarea id="bio" name="bio" rows="4"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                placeholder="Describe your experience and skills...">{{ old('bio', optional($technicianProfile)->bio) }}</textarea>
            <x-input-error :messages="$errors->get('bio')" class="mt-2" />
        </div>

        <div class="flex items-center gap-3">
            <input type="hidden" name="is_available" value="0">
            <input id="is_available" name="is_available" type="checkbox" value="1"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                {{ optional($technicianProfile)->is_available ? 'checked' : '' }}>
            <x-input-label for="is_available" :value="__('Available for bookings')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'technician-profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
