<div>
    @if($pdfId)
    <div class="relative">
        <button wire:click="togglePanel" class="flex items-center space-x-1 text-gray-400 hover:text-white text-xs px-2 py-1 rounded transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Versions ({{ count($versions) }})</span>
        </button>

        @if($showPanel)
        <div class="absolute right-0 top-8 w-72 bg-gray-800 border border-gray-700 rounded-xl shadow-2xl z-50">
            <div class="p-3 border-b border-gray-700 flex justify-between items-center">
                <h3 class="text-white text-sm font-semibold">Version History</h3>
                <button wire:click="togglePanel" class="text-gray-400 hover:text-white">✕</button>
            </div>
            @if(empty($versions))
            <p class="text-gray-500 text-xs p-4 text-center">No versions saved yet. Click "Save PDF" to create a version.</p>
            @else
            <div class="divide-y divide-gray-700 max-h-72 overflow-y-auto">
                @foreach($versions as $version)
                <div class="p-3 flex items-center justify-between">
                    <div>
                        <p class="text-white text-xs font-medium">Version {{ $version['version_number'] }}</p>
                        <p class="text-gray-400 text-xs">{{ $version['created_at'] }} · {{ $version['file_size'] }}</p>
                    </div>
                    <a href="{{ $version['download_url'] }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded-lg transition-colors">
                        ↓ Download
                    </a>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif
    </div>
    @endif
</div>
