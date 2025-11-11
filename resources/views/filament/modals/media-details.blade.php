<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    {{-- Preview --}}
    <div class="lg:col-span-3">
        <div class="bg-gray-100 dark:bg-gray-900 rounded-lg p-6 flex items-center justify-center min-h-[400px]">
            @if (str_starts_with($getRecord()->mime_type ?? '', 'image'))
                <img src="{{ $getRecord()->getUrl() }}" alt="{{ $getRecord()->name }}"
                    class="max-w-full max-h-[500px] object-contain rounded shadow-lg">
            @elseif(str_starts_with($getRecord()->mime_type ?? '', 'video'))
                <video controls class="max-w-full max-h-[500px] rounded shadow-lg" src="{{ $getRecord()->getUrl() }}">
                    Your browser does not support the video tag.
                </video>
            @else
                <div class="text-center">
                    <x-filament::icon icon="heroicon-o-document" class="w-32 h-32 mx-auto mb-4 text-blue-500" />
                    <p class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">
                        {{ $getRecord()->file_name }}
                    </p>
                    <x-filament::button href="{{ $getRecord()->getUrl() }}" download icon="heroicon-o-arrow-down-tray"
                        tag="a" size="lg">
                        Download File
                    </x-filament::button>
                </div>
            @endif
        </div>
    </div>

    {{-- Details --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="attachment-details space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">File name</label>
                <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $getRecord()->name }}</p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">File type</label>
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                    {{ $getRecord()->mime_type }}
                </span>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">File size</label>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $getRecord()->human_readable_size }}
                </p>
            </div>
            @if (str_starts_with($getRecord()->mime_type ?? '', 'image'))
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Dimensions</label>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ $getRecord()->getCustomProperty('width', 'N/A') }} &times;
                        {{ $getRecord()->getCustomProperty('height', 'N/A') }}
                    </p>
                </div>
            @endif
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Upload date</label>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ $getRecord()->created_at->format('Y/m/d H:i') }}</p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">File URL</label>
                <div class="flex gap-2">
                    <input type="text" value="{{ $getRecord()->getUrl() }}" readonly
                        class="flex-1 text-xs bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    <x-filament::button color="gray" size="sm" icon="heroicon-o-clipboard-document"
                        x-data="{ tooltip: 'Copy' }"
                        x-tooltip="tooltip"
                        x-on:click.prevent="window.navigator.clipboard.writeText('{{ $getRecord()->getUrl() }}'); tooltip = 'Copied!'; setTimeout(() => tooltip = 'Copy', 2000)">
                        Copy
                    </x-filament::button>
                </div>
            </div>
        </div>
    </div>
</div>
