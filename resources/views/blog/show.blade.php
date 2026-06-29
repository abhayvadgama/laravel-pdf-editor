@extends('layouts.app')

@section('title', $meta['title'])
@section('description', $meta['description'])
@section('canonical', $meta['canonical'])
@section('og_title', $meta['og_title'])
@section('og_description', $meta['og_description'])
@section('og_image', $meta['og_image'])

@push('schema')
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES) !!}</script>
@if($faqSchema)
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES) !!}</script>
@endif
<script type="application/ld+json">{!! json_encode($breadcrumb, JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex gap-10">
        <!-- Article -->
        <article class="flex-1 min-w-0">
            <!-- Breadcrumb -->
            <nav class="flex items-center text-sm text-gray-500 mb-6 space-x-2">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-primary-600">Blog</a>
                <span>/</span>
                <span class="text-gray-800 truncate">{{ $blog->title }}</span>
            </nav>

            <!-- Category -->
            <div class="mb-4">
                <a href="{{ route('blog.category', $blog->category->slug) }}" class="bg-primary-100 text-primary-700 text-xs font-medium px-3 py-1 rounded-full hover:bg-primary-200">
                    {{ $blog->category->name }}
                </a>
            </div>

            <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mb-6 leading-tight">{{ $blog->title }}</h1>

            <div class="flex items-center space-x-4 text-sm text-gray-500 mb-8 pb-6 border-b border-gray-200">
                <span>{{ $blog->published_at?->format('F d, Y') }}</span>
                <span>·</span>
                <span>{{ $blog->reading_time }} min read</span>
            </div>

            @if($blog->featured_image)
            <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" class="w-full h-64 object-cover rounded-2xl mb-8">
            @endif

            <!-- Table of Contents -->
            @if(count($toc) > 0)
            <div class="bg-gray-50 rounded-xl p-6 mb-8 border border-gray-200">
                <p class="font-semibold text-gray-900 mb-3">Table of Contents</p>
                <ol class="space-y-1">
                    @foreach($toc as $item)
                    <li class="{{ $item['level'] === 3 ? 'ml-4' : '' }}">
                        <a href="#{{ $item['anchor'] }}" class="text-primary-600 hover:text-primary-700 text-sm">{{ $item['text'] }}</a>
                    </li>
                    @endforeach
                </ol>
            </div>
            @endif

            <!-- Content -->
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                {!! $blog->content !!}
            </div>

            <!-- FAQ -->
            @if(!empty($blog->faq_json))
            <div class="mt-10" x-data>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h2>
                <div class="space-y-4">
                    @foreach($blog->faq_json as $faq)
                    <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full text-left px-6 py-4 flex justify-between items-center bg-white hover:bg-gray-50">
                            <span class="font-medium text-gray-900">{{ $faq['question'] }}</span>
                            <svg class="w-5 h-5 text-gray-400 transition-transform flex-shrink-0" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-collapse class="px-6 pb-4 text-gray-600 text-sm">{{ $faq['answer'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- CTA -->
            <div class="mt-12 bg-primary-600 rounded-2xl p-8 text-center text-white">
                <h3 class="text-2xl font-bold mb-2">Ready to Edit Your PDF?</h3>
                <p class="text-blue-100 mb-6">Free online PDF editor. No registration required.</p>
                <a href="{{ route('editor') }}" class="inline-block bg-white text-primary-600 px-8 py-3 rounded-xl font-bold hover:bg-blue-50 transition-colors">
                    Edit PDF Free Now →
                </a>
            </div>
        </article>

        <!-- Sidebar -->
        <aside class="w-72 flex-shrink-0 hidden lg:block">
            <div class="sticky top-20 space-y-6">
                <div class="bg-primary-600 rounded-xl p-5 text-white">
                    <h3 class="font-bold mb-2">Edit PDF Online Free</h3>
                    <p class="text-blue-100 text-sm mb-4">Add text, highlight, draw, sign PDFs. No login.</p>
                    <a href="{{ route('editor') }}" class="block text-center bg-white text-primary-600 rounded-lg py-2.5 font-semibold hover:bg-blue-50 transition-colors">
                        Try It Free →
                    </a>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="font-semibold text-gray-900 mb-4">More Articles</h3>
                    <div class="space-y-4">
                        @foreach($recent->reject(fn($r) => $r->slug === $blog->slug)->take(4) as $post)
                        <a href="{{ route('blog.show', $post->slug) }}" class="block group">
                            <p class="text-sm font-medium text-gray-800 group-hover:text-primary-600 line-clamp-2">{{ $post->title }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $post->reading_time }} min read</p>
                        </a>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="font-semibold text-gray-900 mb-4">PDF Tools</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/add-text-to-pdf" class="text-gray-600 hover:text-primary-600">Add Text to PDF</a></li>
                        <li><a href="/highlight-pdf-online" class="text-gray-600 hover:text-primary-600">Highlight PDF</a></li>
                        <li><a href="/sign-pdf-online" class="text-gray-600 hover:text-primary-600">Sign PDF Online</a></li>
                        <li><a href="/draw-on-pdf" class="text-gray-600 hover:text-primary-600">Draw on PDF</a></li>
                        <li><a href="/annotate-pdf-online" class="text-gray-600 hover:text-primary-600">Annotate PDF</a></li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>
@endpush
@endsection
