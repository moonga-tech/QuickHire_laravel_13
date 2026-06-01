<x-admin-layout title="Users">

    {{-- Filters --}}
    <form method="GET" class="flex gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
            class="border-gray-300 rounded-md shadow-sm text-sm w-64" />
        <select name="role" class="border-gray-300 rounded-md shadow-sm text-sm">
            <option value="">All Roles</option>
            <option value="client" {{ request('role') === 'client' ? 'selected' : '' }}>Clients</option>
            <option value="technician" {{ request('role') === 'technician' ? 'selected' : '' }}>Technicians</option>
        </select>
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Filter</button>
        @if(request('search') || request('role'))
            <a href="{{ route('admin.users.index') }}" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-md text-sm hover:bg-gray-50">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded-lg border border-gray-200">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Name</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Role</th>
                    <th class="px-6 py-3 text-left">Admin</th>
                    <th class="px-6 py-3 text-left">Joined</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $user->email }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $user->role === 'technician' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}">
                                @csrf @method('PATCH')
                                <button class="text-xs {{ $user->is_admin ? 'text-green-600 font-semibold' : 'text-gray-400' }} hover:underline inline-flex items-center gap-1">
                                    @if ($user->is_admin)
                                        <i class="fa-solid fa-circle-check"></i>
                                        Admin
                                    @else
                                        Make Admin
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-3 text-gray-400">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-3">
                            @if (!$user->is_admin)
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                    onsubmit="return confirm('Delete this user?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:underline text-xs">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>

</x-admin-layout>
