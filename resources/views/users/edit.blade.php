<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#003366]">
            {{ isset($user) ? 'Edit User' : 'Add User' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white dark:bg-gray-800 shadow-lg rounded-2xl max-w-lg mx-auto">
        <form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}" method="POST">
            @csrf
            @if(isset($user))
                @method('PUT')
            @endif

            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Name</label>
                <input type="text" name="name" 
                       class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-[#003366]" 
                       value="{{ old('name', $user->name ?? '') }}" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Email</label>
                <input type="email" name="email" 
                       class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-[#003366]" 
                       value="{{ old('email', $user->email ?? '') }}" required>
            </div>

            <!-- Role Dropdown -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Role</label>
                <select name="role" class="w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-2 focus:ring-[#003366]">
                    <option value="candidate" {{ $user->role === 'candidate' ? 'selected' : '' }}>Candidate</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold text-gray-700">
                    {{ isset($user) ? 'New Password (optional)' : 'Password' }}
                </label>
                <input type="password" name="password" 
                       class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-[#003366]">
            </div>

            @if(!isset($user))
            <div class="mb-4">
                <label class="block font-semibold text-gray-700">Confirm Password</label>
                <input type="password" name="password_confirmation" 
                       class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-[#003366]">
            </div>
            @endif

            <div class="mt-6 flex justify-end">
                <a href="{{ route('users.index') }}" 
                   class="mr-3 px-4 py-2 border rounded-xl text-gray-600 hover:bg-gray-100 transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="ms-3 bg-orange-500 hover:bg-orange-600 focus:ring-orange-400 text-white px-6 py-2 rounded-lg">
                    {{ isset($user) ? 'Update' : 'Save' }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
