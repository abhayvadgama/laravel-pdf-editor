@extends('layouts.app')

@section('title', $meta['title'])
@section('description', $meta['description'])
@section('canonical', $meta['canonical'])
@section('og_title', $meta['og_title'])
@section('og_description', $meta['og_description'])

@section('content')
<div class="bg-white border-b border-gray-200 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">PDF Editing Blog</h1>
        <p class="text-gray-600">Guides, tips, and tutorials for editing PDF files online</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex gap-8">
        <!-- Main Content -->
        <div class="flex-1">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($blogs as $blog)
                <article class="bg-white rounded-2xl overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow">
                    @if($blog->featured_image)
                    <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" class="w-full h-44 object-cover">
                    @else
                    <div class="w-full h-44 bg-gradient-to-br from-primary-100 to-blue-100 flex items-center justify-center">
                        <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    @endif
                    <div class="p-5">
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="bg-primary-100 text-primary-700 text-xs font-medium px-2 py-1 rounded-full">{{ $blog->category->name }}</span>
                            <span class="text-gray-400 text-xs">{{ $blog->reading_time }} min read</span>
                        </div>
                        <h2 class="font-semibold text-gray-900 mb-2 line-clamp-2 hover:text-primary-600">
                            <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                        </h2>
                        <p class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $blog->excerpt }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400 text-xs">{{ $blog->published_at?->format('M d, Y') }}</span>
                            <a href="{{ route('blog.show', $blog->slug) }}" class="text-primary-600 text-sm font-medium hover:text-primary-700">Read →</a>
                        </div>
                    </div>
                </article>
                @empty
                <div class="col-span-3 text-center py-12 text-gray-500">No articles published yet.</div>
                @endforelse
            </div>
            <div class="mt-8">{{ $blogs->links() }}</div>
        </div>

        <!-- Sidebar -->
        <div class="w-64 flex-shrink-0 hidden lg:block">
            <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
                <h3 class="font-semibold text-gray-900 mb-4">Categories</h3>
                <ul class="space-y-2">
                    @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('blog.category', $cat->slug) }}" class="flex items-center justify-between text-sm text-gray-700 hover:text-primary-600">
                            <span>{{ $cat->name }}</span>
                            <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">{{ $cat->blogs_count }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-primary-600 rounded-xl p-5 text-white">
                <h3 class="font-semibold mb-2">Edit PDF Free</h3>
                <p class="text-blue-100 text-sm mb-4">No registration required. Works in your browser.</p>
                <a href="{{ route('editor') }}" class="block text-center bg-white text-primary-600 rounded-lg py-2 text-sm font-semibold hover:bg-blue-50 transition-colors">Try Now →</a>
            </div>
        </div>
    </div>
</div>
@endsection
