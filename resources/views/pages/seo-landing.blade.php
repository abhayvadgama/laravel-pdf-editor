@extends('layouts.app')

@section('title', $meta['title'])
@section('description', $meta['description'])
@section('keywords', $meta['keywords'] ?? '')
@section('canonical', $meta['canonical'])
@section('og_title', $meta['og_title'])
@section('og_description', $meta['og_description'])
@section('og_image', $meta['og_image'])

@push('schema')
@foreach($schemas as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endforeach
@endpush

@section('content')
<!-- Hero -->
<section class="bg-gradient-to-br from-primary-600 to-blue-800 text-white py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Breadcrumb -->
        <nav class="flex justify-center text-sm text-blue-200 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <span class="mx-2">/</span>
            <span>{{ $page->page_name }}</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-6">{{ $page->page_name }}</h1>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">{{ $page->meta_description }}</p>
        <a href="{{ route('editor') }}" class="inline-flex items-center bg-white text-primary-600 px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-50 transition-colors shadow-lg">
            Try It Free Now
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
        <p class="text-blue-300 text-sm mt-3">Free · No registration · No download</p>
    </div>
</section>

<!-- Content -->
@if($page->content)
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 prose prose-lg max-w-none">
        {!! $page->content !!}
    </div>
</section>
@endif

<!-- How to Use -->
<section class="py-16 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-12">How to Use {{ $page->page_name }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['num' => '1', 'title' => 'Upload PDF', 'desc' => 'Click "Try It Free" and upload your PDF file. No registration required.'],
                ['num' => '2', 'title' => 'Apply Edits', 'desc' => 'Use the editing tools to annotate, highlight, add text, or draw on your PDF.'],
                ['num' => '3', 'title' => 'Download', 'desc' => 'Click Save & Download to get your edited PDF file instantly.'],
            ] as $step)
            <div class="bg-white rounded-xl p-6 border border-gray-200 text-center">
                <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold text-lg mx-auto mb-4">{{ $step['num'] }}</div>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                <p class="text-gray-600 text-sm">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('editor') }}" class="bg-primary-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-primary-700 transition-colors">
                Start Free →
            </a>
        </div>
    </div>
</section>

<!-- FAQ -->
@if(!empty($meta['faq']))
<section class="py-16 bg-white" x-data>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-10">Frequently Asked Questions</h2>
        <div class="space-y-4">
            @foreach($meta['faq'] as $faq)
            <div class="border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full text-left px-6 py-4 flex justify-between items-center hover:bg-gray-50">
                    <span class="font-medium text-gray-900">{{ $faq['question'] }}</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-collapse class="px-6 pb-4 text-gray-600 text-sm">{{ $faq['answer'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Internal Links -->
<section class="py-12 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 text-center">Related PDF Tools</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach([
                ['url' => '/edit-pdf-online', 'name' => 'Edit PDF Online'],
                ['url' => '/add-text-to-pdf', 'name' => 'Add Text to PDF'],
                ['url' => '/highlight-pdf-online', 'name' => 'Highlight PDF'],
                ['url' => '/sign-pdf-online', 'name' => 'Sign PDF Online'],
                ['url' => '/annotate-pdf-online', 'name' => 'Annotate PDF'],
                ['url' => '/draw-on-pdf', 'name' => 'Draw on PDF'],
                ['url' => '/free-pdf-editor', 'name' => 'Free PDF Editor'],
                ['url' => '/online-pdf-editor', 'name' => 'Online PDF Editor'],
            ] as $tool)
            @if($tool['url'] !== "/{$slug}")
            <a href="{{ $tool['url'] }}" class="bg-white border border-gray-200 rounded-lg px-4 py-2.5 text-sm text-gray-700 hover:border-primary-300 hover:text-primary-600 text-center transition-colors">
                {{ $tool['name'] }}
            </a>
            @endif
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>
@endpush
@endsection
