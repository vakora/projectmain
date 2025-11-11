<div class="rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-6 bg-gray-50 dark:bg-gray-800">
    <div class="flex items-start gap-4">
        @if($backgroundImage)
            <img src="{{ Storage::url($backgroundImage) }}" alt="Hero background" class="w-24 h-24 object-cover rounded">
        @else
            <div class="w-24 h-24 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                <span class="text-gray-400 text-xs">بدون تصویر</span>
            </div>
        @endif

        <div class="flex-1">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $heading }}</h3>

            @if($subheading)
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $subheading }}</p>
            @endif

            @if($buttonText)
                <span class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md">
                    {{ $buttonText }}
                </span>
            @endif
        </div>
    </div>
</div>
