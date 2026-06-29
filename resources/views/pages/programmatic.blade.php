@extends('layouts.app')

@section('title', $meta['title'])
@section('description', $meta['description'])
@section('canonical', $meta['canonical'])
@section('og_title', $meta['og_title'])
@section('og_description', $meta['og_description'])

@push('schema')
@foreach($schemas as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endforeach
@endpush

@section('content')
<section class="bg-gradient-to-br from-primary-600 to-blue-800 text-white py-16">
    <div class="max-w-5xl mx-auto px-4 text-center">
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-4">{{ $data['heading'] }}</h1>
        <p class="text-xl text-blue-100 mb-8">{{ $meta['description'] }}</p>
        <a href="{{ route('editor') }}" class="inline-flex items-center bg-white text-primary-600 px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-50 transition-colors">
            Try It Free Now →
        </a>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 prose prose-lg max-w-none">
        <p>{{ $data['content'] }}</p>
    </div>
</section>

@if(!empty($meta['faq']))
<section class="py-16 bg-gray-50" x-data>
    <div class="max-w-3xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-center mb-10">Frequently Asked Questions</h2>
        <div class="space-y-4">
            @foreach($meta['faq'] as $faq)
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full text-left px-6 py-4 flex justify-between items-center">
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

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>
@endpush
@endsection
