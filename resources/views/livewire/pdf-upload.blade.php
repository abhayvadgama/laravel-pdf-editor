<div>
    @if(!$uploaded)
    <div class="w-full" x-data="{ dragging: false }"
         @dragover.prevent="dragging = true"
         @dragleave="dragging = false"
         @drop.prevent="dragging = false; $wire.upload('pdf', $event.dataTransfer.files[0])">

        <label for="pdf-livewire-upload" :class="{ 'border-blue-500 bg-blue-50': dragging }"
               class="block border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center cursor-pointer hover:border-primary-400 hover:bg-primary-50 transition-all">

            @if($uploading)
            <div class="flex flex-col items-center">
                <svg class="animate-spin w-10 h-10 text-primary-500 mb-3" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-primary-600 font-medium">Uploading PDF...</p>
            </div>
            @else
            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            <p class="font-semibold text-gray-700 mb-1">Click or drag to upload PDF</p>
            <p class="text-gray-400 text-sm">PDF files up to 10MB</p>
            @endif

            <input type="file" id="pdf-livewire-upload" wire:model="pdf" accept=".pdf" class="hidden">
        </label>

        @if($error)
        <div class="mt-3 bg-red-50 border border-red-200 rounded-xl p-3">
            <p class="text-red-600 text-sm">{{ $error }}</p>
        </div>
        @endif
    </div>
    @else
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
        <svg class="w-8 h-8 text-green-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-green-700 font-medium">PDF uploaded successfully!</p>
    </div>
    @endif
</div>
