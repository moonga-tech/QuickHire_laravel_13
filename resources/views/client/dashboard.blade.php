<x-app-layout>
    <h1 class="text-2xl font-semibold mb-4">Client Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg border p-4">Pending: {{ $stats['pending'] }}</div>
        <div class="bg-white rounded-lg border p-4">Accepted: {{ $stats['accepted'] }}</div>
        <div class="bg-white rounded-lg border p-4">Completed: {{ $stats['completed'] }}</div>
    </div>

    <h2 class="text-lg font-medium mb-2">Recent Bookings</h2>
    <div class="bg-white rounded-lg border">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-4 py-2 text-left">Technician</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBookings as $b)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $b->technician->name }}</td>
                        <td class="px-4 py-2">{{ ucfirst($b->status) }}</td>
                        <td class="px-4 py-2">{{ $b->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
