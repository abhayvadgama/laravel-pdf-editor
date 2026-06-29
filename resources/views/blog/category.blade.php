@extends('layouts.app')

@section('title', $meta['title'])
@section('description', $meta['description'])
@section('canonical', $meta['canonical'])

@section('content')
<div class="bg-white border-b border-gray-200 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="text-sm text-gray-500 mb-3 flex space-x-2">
            <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-primary-600">Blog</a>
            <span>/</span>
            <span>{{ $category['name'] }}</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900">{{ $category['name'] }}</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($blogs as $blog)
        <article class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-5">
                <h2 class="font-semibold text-gray-900 mb-2 hover:text-primary-600">
                    <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                </h2>
                <p class="text-gray-600 text-sm line-clamp-2 mb-3">{{ $blog->excerpt }}</p>
                <a href="{{ route('blog.show', $blog->slug) }}" class="text-primary-600 text-sm font-medium">Read more →</a>
            </div>
        </article>
        @empty
        <p class="col-span-3 text-center text-gray-500 py-10">No articles in this category yet.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $blogs->links() }}</div>
</div>
@endsection
