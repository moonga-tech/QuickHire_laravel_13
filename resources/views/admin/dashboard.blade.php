<x-admin-layout title="Dashboard">

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 p-5 text-center">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['users'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Users</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $stats['technicians'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Technicians</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 text-center">
            <p class="text-3xl font-bold text-green-600">{{ $stats['clients'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Clients</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 text-center">
            <p class="text-3xl font-bold text-purple-600">{{ $stats['bookings'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Bookings</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 text-center">
            <p class="text-3xl font-bold text-yellow-500">{{ $stats['pending'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Pending</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 text-center">
            <p class="text-3xl font-bold text-blue-500">{{ $stats['completed'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Completed</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 text-center">
            <p class="text-3xl font-bold text-indigo-600">{{ $stats['categories'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Categories</p>
        </div>
    </div>

    {{-- Recent Bookings --}}
    <div class="bg-white rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Recent Bookings</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Client</th>
                    <th class="px-6 py-3 text-left">Technician</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($recentBookings as $booking)
                    <tr>
                        <td class="px-6 py-3">{{ $booking->client->name }}</td>
                        <td class="px-6 py-3">{{ $booking->technician->name }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $booking->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $booking->status === 'accepted'  ? 'bg-green-100 text-green-700'  : '' }}
                                {{ $booking->status === 'declined'  ? 'bg-red-100 text-red-700'      : '' }}
                                {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700'    : '' }}
                            ">{{ ucfirst($booking->status) }}</span>
                        </td>
                        <td class="px-6 py-3 text-gray-400">{{ $booking->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-admin-layout>
