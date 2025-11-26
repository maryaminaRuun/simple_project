<x-layouts.app :title="__('User')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <!-- Top Section -->
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Users</h2>

            <!-- Add User Button -->
            <a href="{{ route('users.create') }}"
               class="px-4 py-2 bg-blue-600 text-black rounded-lg hover:bg-blue-700">
               + Add User
            </a>
        </div>

        <!-- Users Table -->
        <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700 mt-4">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-100 dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($users as $user)
                        <tr>
                            <td class="px-4 py-3">{{ $user->id }}</td>
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->role }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="text-blue-600 hover:underline">Edit</a>
                                |
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline"
                                            onclick="return confirm('Delete this user?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-center">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-layouts.app>
