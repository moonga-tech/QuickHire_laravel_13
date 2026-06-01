<x-admin-layout title="Bookings">

    <div class="mb-6">
        <h3 class="font-semibold text-gray-800">Bookings</h3>
    </div>

    <div class="bg-white rounded-lg border">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Client</th>
                    <th class="px-6 py-3 text-left">Technician</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($bookings as $booking)
                    <tr>
                        <td class="px-6 py-3">{{ $booking->client->name }}</td>
                        <td class="px-6 py-3">{{ $booking->technician->name }}</td>
                        <td class="px-6 py-3">{{ ucfirst($booking->status) }}</td>
                        <td class="px-6 py-3 text-gray-400">{{ $booking->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-3">
                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Delete this booking?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-xs hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $bookings->links() }}
        </div>
    </div>

</x-admin-layout>
<x-admin-layout title="Bookings">

    {{-- Filter --}}
    <form method="GET" class="flex gap-3 mb-6">
        <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
            <option value="">All Statuses</option>
            @foreach (['pending','accepted','declined','completed'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Filter</button>
        @if(request('status'))
            <a href="{{ route('admin.bookings.index') }}" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-md text-sm hover:bg-gray-50">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded-lg border border-gray-200">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Client</th>
                    <th class="px-6 py-3 text-left">Technician</th>
                    <th class="px-6 py-3 text-left">Description</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($bookings as $booking)
                    <tr>
                        <td class="px-6 py-3 text-gray-800">{{ $booking->client->name }}</td>
                        <td class="px-6 py-3 text-gray-800">{{ $booking->technician->name }}</td>
                        <td class="px-6 py-3 text-gray-500 max-w-xs truncate">{{ $booking->description }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $booking->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $booking->status === 'accepted'  ? 'bg-green-100 text-green-700'  : '' }}
                                {{ $booking->status === 'declined'  ? 'bg-red-100 text-red-700'      : '' }}
                                {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700'    : '' }}
                            ">{{ ucfirst($booking->status) }}</span>
                        </td>
                        <td class="px-6 py-3 text-gray-400">{{ $booking->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-3">
                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                                onsubmit="return confirm('Delete this booking?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $bookings->withQueryString()->links() }}
        </div>
    </div>

</x-admin-layout>
