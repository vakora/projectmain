<!-- resources/views/filament/forms/components/rich-editor/blocks/hero/preview.blade.php -->
<div class="relative bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg overflow-hidden" style="min-height: 200px;">
    @if($image)
        <img src="{{ asset('storage/' . $image) }}" alt="{{ $heading }}" class="absolute inset-0 w-full h-full object-cover opacity-50">
    @endif
    <div class="relative z-10 p-8 text-white">
        <h2 class="text-3xl font-bold mb-2">{{ $heading }}</h2>
        @if($subheading)
            <p class="text-lg mb-4 opacity-90">{{ $subheading }}</p>
        @endif
        @if($buttonText)
            <button class="px-6 py-2 bg-white text-blue-600 rounded-lg font-semibold hover:bg-gray-100 transition">
                {{ $buttonText }}
            </button>
        @endif
    </div>
</div>
