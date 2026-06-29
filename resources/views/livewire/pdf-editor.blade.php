<div wire:ignore.self>
    @if($error)
    <div class="fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl z-50 shadow-lg">
        {{ $error }}
        <button wire:click="$set('error', null)" class="ml-2 font-bold">✕</button>
    </div>
    @endif

    @if($saved && $downloadUrl)
    <div class="fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl z-50 shadow-lg flex items-center space-x-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>PDF saved!</span>
        <a href="{{ $downloadUrl }}" class="bg-green-600 text-white px-3 py-1 rounded-lg text-sm font-medium">Download</a>
        <button wire:click="$set('saved', false)" class="font-bold">✕</button>
    </div>
    @endif
</div>
