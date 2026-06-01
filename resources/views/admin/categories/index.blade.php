<x-admin-layout title="Categories">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Add Category --}}
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Add Category</h3>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="name" value="Name" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                        :value="old('name')" placeholder="e.g. Electrician" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="icon" value="Icon (Font Awesome class)" />
                    <x-text-input id="icon" name="icon" type="text" class="mt-1 block w-full"
                        :value="old('icon')" placeholder="e.g. fa-solid fa-bolt" />
                    <x-input-error :messages="$errors->get('icon')" class="mt-1" />
                </div>
                <x-primary-button>Add Category</x-primary-button>
            </form>
        </div>

        {{-- Categories List --}}
        <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">Icon</th>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-left">Technicians</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-6 py-3 text-2xl">
                                @if (str_starts_with($category->icon, 'fa-'))
                                    <i class="{{ $category->icon }}"></i>
                                @else
                                    {{ $category->icon }}
                                @endif
                            </td>
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $category->name }}</td>
                            <td class="px-6 py-3 text-gray-500">{{ $category->technician_profiles_count }}</td>
                            <td class="px-6 py-3">
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                    onsubmit="return confirm('Delete this category?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:underline text-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>
