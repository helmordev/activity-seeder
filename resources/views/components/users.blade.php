<div class="card-dark overflow-hidden shadow-xl rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center">
            <span class="mr-2">👥</span> Recent Users
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($users as $user)
            <div class="card-secondary rounded-lg p-4 flex items-center space-x-4 hover:border-yellow-500 border border-gray-600 transition-all duration-300">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-white">{{ $user->name }}</h4>
                    <p class="text-primary text-sm">{{ $user->username }}</p>
                    <p class="text-gray-400 text-xs">{{ $user->email }}</p>
                    <p class="text-gray-500 text-xs mt-1">
                        Joined {{ $user->created_at->format('M d, Y') }}
                    </p>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8">
                <p class="text-gray-400 text-lg">No users available.</p>
            </div>
            @endforelse
        </div>

        <!-- Users Pagination -->
        <div class="mt-6">
            <div class="flex justify-center">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
