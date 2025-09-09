<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#003366]">Users Management</h2>
    </x-slot>

    <div class="p-6 bg-white dark:bg-gray-800 shadow-lg rounded-2xl">
        <!-- Top bar with Add + Search -->
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('users.create') }}" 
               class="ms-3 bg-orange-500 hover:bg-orange-600 focus:ring-orange-400 text-white px-6 py-2 rounded-lg">
                + Add User
            </a>

            <!-- Search form -->
            <form method="GET" action="{{ route('users.index') }}" class="flex items-center">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by name or email..."
                       class="border border-gray-300 p-2 rounded-l-xl focus:ring-2 focus:ring-[#003366]">
                <button type="submit" 
                        class="px-3 py-2 bg-[#003366] text-white rounded-r-xl hover:bg-[#00509E] transition">
                    Search
                </button>
            </form>
        </div>

        <!-- Success message -->
        @if(session('success'))
            <div class="mb-4 p-2 bg-green-100 text-green-700 border border-green-300 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Users table -->
        <table class="w-full border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-[#003366] text-white text-left">
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr class="border-b hover:bg-gray-100 transition">
                    <td class="px-4 py-3">{{ $user->id }}</td>
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-sm rounded-xl 
                            {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('users.edit', $user) }}" 
                           class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Are you sure?')" 
                                    class="ml-3 text-red-600 hover:text-red-800 font-semibold">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No users found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
