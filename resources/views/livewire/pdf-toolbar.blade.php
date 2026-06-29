<div class="flex items-center space-x-2 flex-wrap gap-y-2">
    <button wire:click="setTool('select')" class="px-3 py-1.5 text-xs rounded-lg font-medium transition-colors {{ $activeTool === 'select' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
        ↖ Select
    </button>
    <button wire:click="setTool('text')" class="px-3 py-1.5 text-xs rounded-lg font-medium transition-colors {{ $activeTool === 'text' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
        T Text
    </button>
    <button wire:click="setTool('highlight')" class="px-3 py-1.5 text-xs rounded-lg font-medium transition-colors {{ $activeTool === 'highlight' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
        ✦ Highlight
    </button>
    <button wire:click="setTool('draw')" class="px-3 py-1.5 text-xs rounded-lg font-medium transition-colors {{ $activeTool === 'draw' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
        ✏ Draw
    </button>
    <button wire:click="setTool('shape')" class="px-3 py-1.5 text-xs rounded-lg font-medium transition-colors {{ $activeTool === 'shape' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
        ◻ Shapes
    </button>
    <button wire:click="setTool('signature')" class="px-3 py-1.5 text-xs rounded-lg font-medium transition-colors {{ $activeTool === 'signature' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
        ✍ Sign
    </button>
</div>
