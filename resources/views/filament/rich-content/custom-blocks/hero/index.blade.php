<section class="relative py-20 px-6 rounded-xl overflow-hidden mb-8"
    @if($backgroundImage)
        style="background-image: url('{{ Storage::url($backgroundImage) }}'); background-size: cover; background-position: center;"
    @endif
>
    @if($backgroundImage)
        <div class="absolute inset-0 bg-black/50"></div>
    @endif

    <div class="relative z-10 max-w-4xl mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-bold {{ $backgroundImage ? 'text-white' : 'text-gray-900' }} mb-4">
            {{ $heading }}
        </h1>

        @if($subheading)
            <p class="text-xl {{ $backgroundImage ? 'text-gray-200' : 'text-gray-600' }} mb-8">
                {{ $subheading }}
            </p>
        @endif

        @if($buttonText && $buttonUrl)
            <a href="{{ $buttonUrl }}"
               class="inline-flex items-center px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                {{ $buttonText }}
            </a>
        @endif
    </div>
</section>
