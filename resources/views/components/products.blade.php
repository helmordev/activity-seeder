<div class="card-dark overflow-hidden shadow-xl rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center">
            <span class="mr-2">🛍️</span>Products
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $product)
            <div class="card-secondary rounded-lg p-6 hover:border-yellow-500 border border-gray-600 transition-all duration-300 hover:shadow-lg">
                <h3 class="font-bold text-white text-lg mb-3 line-clamp-2">{{ $product->title }}</h3>
                <p class="text-gray-300 text-sm mb-4 leading-relaxed">{{ Str::limit($product->description, 120) }}</p>
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 bg-primary text-secondary text-xs font-bold rounded-full uppercase tracking-wide">
                        {{ ucfirst($product->status) }}
                    </span>
                    <span class="text-xs text-gray-400 flex items-center">
                        <span class="mr-1">📅</span>
                        {{ $product->created_at->format('M d, Y') }}
                    </span>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8">
                <p class="text-gray-400 text-lg">No active products available.</p>
            </div>
            @endforelse
        </div>

        <!-- Products Pagination -->
        <div class="mt-8">
            <div class="flex justify-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
