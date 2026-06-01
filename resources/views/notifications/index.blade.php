<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Notifications</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($notifications->isEmpty())
                <p class="text-gray-500 text-center py-20">No notifications yet.</p>
            @else
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 divide-y divide-gray-100">
                    @foreach ($notifications as $notification)
                        <a href="{{ $notification->data['url'] ?? '/dashboard' }}"
                           class="flex items-start gap-4 px-5 py-4 hover:bg-gray-50 transition">
                            <div class="text-2xl mt-0.5">🔔</div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-800">{{ $notification->data['message'] }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
