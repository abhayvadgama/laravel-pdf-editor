<div wire:ignore>
    @if($pdfId)
    <div class="flex items-center justify-between bg-gray-800 px-3 py-1.5 text-xs text-gray-300">
        <div class="flex items-center space-x-2">
            <button wire:click="rotate()" title="Rotate">⟳</button>
            <span>Page {{ $currentPage }} / {{ $totalPages }}</span>
        </div>
        <div class="flex items-center space-x-2">
            <button wire:click="setZoom({{ $zoom - 0.1 }})">−</button>
            <span>{{ round($zoom * 100) }}%</span>
            <button wire:click="setZoom({{ $zoom + 0.1 }})">+</button>
            <button wire:click="toggleThumbnails()">☰</button>
        </div>
    </div>
    @endif
</div>
