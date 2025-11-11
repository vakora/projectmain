<!-- resources/views/filament/forms/components/rich-editor/blocks/hero/index.blade.php -->
<section class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500" style="min-height: 600px;">
    @if($image)
        <div class="absolute inset-0">
            <img src="{{ asset('storage/' . $image) }}" alt="{{ $heading }}" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
        </div>
    @endif

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">
                {{ $heading }}
            </h1>

            @if($subheading)
                <p class="text-xl md:text-2xl text-gray-200 mb-8 leading-relaxed">
                    {{ $subheading }}
                </p>
            @endif

            @if($buttonText && $buttonUrl)
                <a href="{{ $buttonUrl }}" class="inline-flex items-center px-8 py-4 bg-white text-gray-900 rounded-xl font-bold text-lg hover:bg-gray-100 transform hover:scale-105 transition duration-300 shadow-2xl">
                    {{ $buttonText }}
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
            @endif
        </div>
    </div>
</section>
