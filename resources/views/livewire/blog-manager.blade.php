<div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($blogs as $blog)
        <article class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-5">
                <span class="text-xs text-primary-600 font-medium">{{ $blog->category->name }}</span>
                <h3 class="font-semibold text-gray-900 mt-1 mb-2 line-clamp-2">
                    <a href="{{ route('blog.show', $blog->slug) }}" class="hover:text-primary-600">{{ $blog->title }}</a>
                </h3>
                <p class="text-gray-600 text-sm line-clamp-2 mb-3">{{ $blog->excerpt }}</p>
                <a href="{{ route('blog.show', $blog->slug) }}" class="text-primary-600 text-sm font-medium">Read more →</a>
            </div>
        </article>
        @empty
        <p class="col-span-3 text-center text-gray-500 py-8">No articles yet.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $blogs->links() }}</div>
</div>
