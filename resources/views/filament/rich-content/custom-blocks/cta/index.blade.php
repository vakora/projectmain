<div class="my-8 p-8 rounded-xl bg-gradient-to-r from-{{ $style }}-500 to-{{ $style }}-600 text-white">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-4">{{ $title }}</h2>

        @if($description)
            <p class="text-lg mb-6 opacity-90">{{ $description }}</p>
        @endif

        <a href="{{ $button_url }}"
           class="inline-flex items-center px-8 py-3 bg-white text-{{ $style }}-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
            {{ $button_text }}
        </a>
    </div>
</div>
