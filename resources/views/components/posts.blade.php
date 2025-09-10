<div class="card-dark overflow-hidden shadow-xl rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center">
            <span class="mr-2">📝</span> Recent Posts
        </h2>
        <div class="space-y-6">
            @forelse($posts as $post)
            <div class="card-secondary rounded-lg p-4 border-l-4 border-yellow-500">
                <p class="text-white leading-relaxed mb-3">{{ Str::limit($post->comment, 200) }}</p>
                <div class="flex flex-wrap gap-4 text-sm">
                    <span class="flex items-center text-primary">
                        <span class="mr-1">👍</span> {{ number_format($post->like) }} likes
                    </span>
                    <span class="flex items-center text-primary">
                        <span class="mr-1">📤</span> {{ number_format($post->share_total) }} shares
                    </span>
                    <span class="flex items-center text-gray-400">
                        <span class="mr-1">📅</span> {{ $post->created_at->format('M d, Y') }}
                    </span>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <p class="text-gray-400 text-lg">No posts available.</p>
            </div>
            @endforelse
        </div>

        <!-- Posts Pagination -->
        <div class="mt-6">
            <div class="flex justify-center">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</div>
